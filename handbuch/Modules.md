# Modules

FamilyOS is one app with several modules. Today there is **Tasks**; a shopping list and recipes with meal planning will follow as further modules.

## For families

- **Home** (`/`): a greeting, the notification card and one card per module (e.g. the next open tasks).
- **Navigation:** on phones a tab bar at the bottom (Home, one tab per module, Family); on larger screens the same entries at the top. The logo goes home, "Sign out" is at the top right.
- All modules are on for every family.

## For operators

`config/familyos.php` lists the active modules in tab bar order:

```php
'modules' => ['tasks'],
```

A key without a registered module is ignored.

## For developers

- A module implements `App\Modules\Contracts\Module`: key, translated label, icon (Blade view), web route for the navigation, API prefix, Filament resources and home widgets (`App\Modules\Contracts\HomeWidget`).
- It registers itself in its own service provider (in `register()`, listed in `bootstrap/providers.php` after `ModuleServiceProvider`): `app(ModuleRegistry::class)->register(new MyModule)`.
- Navigation, home page widgets and the admin panel's resources are built from `App\Modules\ModuleRegistry` only.
- Modules never use another module's models or tables. Cross-module work goes through contracts in `App\Modules\Contracts`, e.g. `ShoppingListSink` (add items to a family's shopping list; implemented by the shopping module, used by recipes).
- The tasks module (`App\Modules\Tasks`) describes the existing tasks feature; its logic stays in `App\Services\Tasks\TaskService`.
- Every text goes through `__()` and is translated in `lang/de.json`, `lang/fr.json` and `lang/es.json`; `tests/Unit/TranslationsTest.php` fails on a missing key. Product names in texts use the `:app` placeholder with `config('app.name')`.
