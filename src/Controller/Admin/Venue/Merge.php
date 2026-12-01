<?php

namespace Base\Agenda\Controller\Admin\Venue;

use Base\Admin\Attribute\CrudAction;
use Base\Admin\Config\Action;
use Base\Admin\Controller\AbstractCrudAction;
use Base\Agenda\Controller\Admin\Crud\VenueCrudController;
use Base\Agenda\Entity\Event;
use Base\Agenda\Entity\Venue;
use Base\Agenda\Repository\VenueRepository;
use Base\Database\Repository\Finder\Key;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * The house merged into another: the page lists the others, the likely
 * same first (the same town, a name a letter or two apart), with their
 * dates; posted, the dates move and this house goes.
 */
#[CrudAction('/{entityId}/merge', methods: ['GET', 'POST'], crud: VenueCrudController::class)]
final class Merge extends AbstractCrudAction
{
    public function __construct(private readonly TranslatorInterface $translator)
    {
    }

    public function __invoke(Request $request, string $entityId): Response
    {
        /** @var Venue $venue */
        $venue = $this->findEntity($entityId);
        /** @var VenueRepository $venues */
        $venues = $this->repositories()->of(Venue::class);

        if ($request->isMethod('POST')) {
            $into = $venues->find($request->request->getInt('into'));
            if (!$into instanceof Venue || $into->getId() === $venue->getId()) {
                $this->addFlash('danger', '@agenda.admin.venue.merge.choose');

                return $this->redirect($this->crudUrl('merge', $venue->getId()));
            }
            $name = $venue->getLabel();
            $moved = $venues->merge($venue, $into);
            $this->addFlash('success', $this->translator->trans('admin.venue.flash.merged', ['from' => $name, 'into' => $into->getLabel(), 'count' => $moved], 'agenda'));

            return $this->redirect($this->crudUrl(Action::DETAIL, $into->getId()));
        }

        // The dates of each house: a count per house (a site has a few dozen), where one GROUP BY counted them all.
        $events = $this->repositories()->of(Event::class);
        $all = $venues->findAllByName();
        $counts = [];
        foreach ($all as $house) {
            $counts[$house->getId()] = $events->count(['venue' => Key::of($house)]);
        }
        $others = [];
        foreach ($all as $other) {
            if ($other->getId() !== $venue->getId()) {
                $others[] = ['venue' => $other, 'dates' => $counts[$other->getId()] ?? 0, 'likeness' => self::likeness($venue, $other)];
            }
        }
        usort($others, fn (array $a, array $b) => [$b['likeness'] >= 80, $b['likeness']] <=> [$a['likeness'] >= 80, $a['likeness']] ?: strcasecmp((string) $a['venue']->getName(), (string) $b['venue']->getName()));

        return $this->renderCrud('@Agenda/admin/venue_merge.html.twig', [
            'venue' => $venue,
            'dates' => $counts[$venue->getId()] ?? 0,
            'others' => $others,
        ]);
    }

    /** How alike two houses are, 0 to 100: their names compared (cases and accents aside), the same town counting. */
    private static function likeness(Venue $a, Venue $b): int
    {
        similar_text(Venue::slugify($a->getName(), null), Venue::slugify($b->getName(), null), $percent);
        $sameTown = null !== $a->getCity() && Venue::slugify($a->getCity(), null) === Venue::slugify((string) $b->getCity(), null);

        return (int) min(100, round($percent + ($sameTown ? 15 : 0)));
    }
}
