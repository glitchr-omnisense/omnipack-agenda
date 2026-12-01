# Changelog

## 2.2.0

- The back office's actions are pages of their own (omnipack/admin 2.2's `#[CrudAction]`, required):
  `Controller\Admin\Event\Duplicate`, `Sync` and `Venue\Merge`, each with the services it uses.
  `VenueCrudController::setAgendaTranslator()` is gone. Routes, addresses, tokens and permissions unchanged.
Doctrine is the site's choice: the bundle requires no Doctrine package and runs on omnibridge/eloquent as on
omnibridge/doctrine (omnisense/omnibase 7.2, omnibridge/symfony 3.2). Nothing changes in its code.

- `doctrine/orm` and `doctrine/doctrine-bundle` leave `require` (they stay in `require-dev` for the Doctrine half of
  the suite). A site on Doctrine requires them itself, with `omnibridge/doctrine`; one on Eloquent requires
  `omnibridge/eloquent` - both suggested. `omnisense/omnibase` `^7.2`, `omnibridge/symfony` `^3.2`: the
  entities are discovered (`src/Entity`) on either persistence.
- Tested without Doctrine: `tests/WithoutDoctrineTest` boots the bundle on `Base\Testing\PackageKernel`, Doctrine's
  namespaces absent, makes the schema with `omnibridge:schema:create` and writes and reads a record.

## 2.0.0

omnibase/agenda: the dates of an omnibase site and their venues - upcoming, past, an ICS import, venues merged - on omnisense/omnibase 7.0's agnostic repositories (the finder language), any persistence behind them.
