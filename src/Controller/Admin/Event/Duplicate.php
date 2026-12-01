<?php

namespace Base\Agenda\Controller\Admin\Event;

use Base\Admin\Attribute\CrudAction;
use Base\Admin\Config\Action;
use Base\Admin\Controller\AbstractCrudAction;
use Base\Agenda\Controller\Admin\Crud\EventCrudController;
use Base\Agenda\Entity\Event;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Translation\TranslatorInterface;

/** A copy of the date, a draft, to set the next one of a tour: same venue, same programme. */
#[CrudAction('/{entityId}/duplicate', crud: EventCrudController::class)]
final class Duplicate extends AbstractCrudAction
{
    public function __construct(private readonly TranslatorInterface $translator)
    {
    }

    public function __invoke(string $entityId): Response
    {
        /** @var Event $event */
        $event = $this->findEntity($entityId);
        $copy = $event->duplicate(' ('.$this->translator->trans('admin.event.copy', [], 'agenda').')');
        $this->unitOfWork()->persist($copy);
        $this->unitOfWork()->flush();
        $this->addFlash('success', '@agenda.admin.event.flash.duplicated');

        return $this->redirect($this->crudUrl(Action::EDIT, $copy->getId()));
    }
}
