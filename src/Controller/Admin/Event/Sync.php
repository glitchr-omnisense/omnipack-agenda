<?php

namespace Base\Agenda\Controller\Admin\Event;

use Base\Admin\Attribute\CrudAction;
use Base\Admin\Controller\AbstractCrudAction;
use Base\Agenda\Controller\Admin\Crud\EventCrudController;
use Base\Agenda\Service\IcsImporter;
use Symfony\Component\HttpFoundation\Response;

/** The calendars read now: what they would change, on the calendar page, before "Apply". */
#[CrudAction('/sync', methods: ['GET'], crud: EventCrudController::class)]
final class Sync extends AbstractCrudAction
{
    public function __construct(private readonly IcsImporter $importer)
    {
    }

    public function __invoke(): Response
    {
        if (!$this->importer->hasSources()) {
            $this->addFlash('warning', '@agenda.admin.event.flash.no_source');

            return $this->redirectToIndex();
        }

        return $this->redirectToRoute('agenda_admin_calendar', ['preview' => 1, '_fragment' => 'preview']);
    }
}
