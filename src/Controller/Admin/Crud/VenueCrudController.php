<?php

namespace Base\Agenda\Controller\Admin\Crud;

use Base\Admin\Attribute\OpenToAdmins;
use Base\Admin\Config\Action;
use Base\Admin\Config\Actions;
use Base\Admin\Config\Crud;
use Base\Admin\Controller\AbstractCrudController;
use Base\Admin\Filter\Filters;
use Base\Agenda\Entity\Venue;
use Base\Field\ArrayField;
use Base\Field\CountryField;
use Base\Field\IdField;
use Base\Field\ImageField;
use Base\Field\NumberField;
use Base\Field\TextField;

/**
 * The houses the dates are played in: typed once, chosen on every date.
 * The importer opens one for each new LOCATION it reads - with the name
 * and the town only: the address, the map, the site and the photo (shown
 * on every date there that has no picture of its own) are completed here.
 * Two houses that are one ("Pärnu Concert Hall", "Pärmu Concert Hall")
 * are merged: "Merge into…" moves the dates of one into the other, which
 * keeps the spelling that went, for the calendars that still write it.
 */
#[OpenToAdmins(actions: ['merge'])]
class VenueCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Venue::class;
    }

    public static function getPreferredIcon(): ?string
    {
        return 'fa-solid fa-landmark';
    }

    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)->setDefaultSort(['name' => 'ASC']);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters->add('city')->add('country');
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();
        yield TextField::new('name', '@agenda.admin.venue.name')->setColumns(6);
        yield TextField::new('hall', '@agenda.admin.venue.hall')->setRequired(false)->setColumns(6)->hideOnIndex();
        yield TextField::new('address', '@agenda.admin.venue.address')->setRequired(false)->setColumns(6)->hideOnIndex();
        yield TextField::new('postcode', '@agenda.admin.venue.postcode')->setRequired(false)->setColumns(2)->hideOnIndex();
        yield TextField::new('city', '@agenda.admin.venue.city')->setRequired(false)->setColumns(4);
        yield CountryField::new('country', '@agenda.admin.venue.country')->setRequired(false)->setColumns(4);
        yield TextField::new('website', '@agenda.admin.venue.website')->setRequired(false)->setColumns(4)->hideOnIndex();
        yield TextField::new('mapUrl', '@agenda.admin.venue.map_url')->setRequired(false)->setColumns(4)->hideOnIndex()->setHelp('@agenda.admin.venue.map_url_help');
        yield NumberField::new('latitude', '@agenda.admin.venue.latitude')->setRequired(false)->setColumns(2)->hideOnIndex();
        yield NumberField::new('longitude', '@agenda.admin.venue.longitude')->setRequired(false)->setColumns(2)->hideOnIndex();
        yield ImageField::new('photo', '@agenda.admin.venue.photo')->setRequired(false)->setColumns(6)->setHelp('@agenda.admin.venue.photo_help');
        yield TextField::new('photoCredit', '@agenda.admin.venue.photo_credit')->setRequired(false)->setColumns(6)->hideOnIndex()->setHelp('@agenda.admin.venue.photo_credit_help');
        yield ArrayField::new('aliases', '@agenda.admin.venue.aliases')->onlyOnDetail();
        yield TextField::new('slug', '@agenda.admin.venue.slug')->onlyOnDetail();
    }

    public function configureActions(Actions $actions): Actions
    {
        $actions = parent::configureActions($actions);
        foreach ([Actions::PAGE_INDEX, Actions::PAGE_DETAIL, Actions::PAGE_EDIT] as $page) {
            $actions->add($page, Action::new('merge', '@agenda.admin.venue.action.merge', 'fa-solid fa-code-merge')->linkToCrudAction('merge'));
        }

        return $actions;
    }
}
