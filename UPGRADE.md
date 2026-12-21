# Upgrading to SEO Fields 6 (Craft 6)

This guide lists what you need to update in your project and custom code when moving to SEO Fields 6.

## Requirements

- Craft CMS 6
- PHP 8.5
- SEO Fields 5.0 or later. Update to the latest 5.x on Craft 5 first: the Craft 6 version no longer ships the migrations from older versions
- `craftcms/yii2-adapter` is no longer needed

## Breaking changes

### Classes and namespaces

Classes moved to Laravel-style folders. The root namespace (`studioespresso\seofields`) is unchanged.

| Before | After |
| --- | --- |
| `studioespresso\seofields\fields\SeoField` | `studioespresso\seofields\Fields\SeoField` |
| `studioespresso\seofields\models\SeoFieldModel` | `studioespresso\seofields\Data\SeoFieldModel` |
| `studioespresso\seofields\models\SeoDefaultsModel` | `studioespresso\seofields\Data\SeoDefaultsModel` |
| `studioespresso\seofields\models\Settings` | `studioespresso\seofields\Settings` |
| `studioespresso\seofields\records\DefaultsRecord` | `studioespresso\seofields\Models\DefaultsRecord` |
| `studioespresso\seofields\records\NotFoundRecord` | `studioespresso\seofields\Models\NotFoundRecord` |
| `studioespresso\seofields\records\RedirectRecord` | `studioespresso\seofields\Models\RedirectRecord` |
| `studioespresso\seofields\services\*` | `studioespresso\seofields\Services\*` |
| `studioespresso\seofields\events\RegisterSeoElementEvent` | `studioespresso\seofields\Events\RegisterSeoElementEvent` |
| `studioespresso\seofields\extensions\SeoFieldsExtension` | `studioespresso\seofields\Twig\SeoFieldsExtension` |
| `studioespresso\seofields\jobs\MigrateFieldDataJob` | `studioespresso\seofields\Jobs\MigrateFieldDataJob` |

Existing SEO fields keep working: the old field class name, as stored in the database and project config, still resolves.

`NotFoundModel` and `RedirectModel` are gone; use the `NotFoundRecord` and `RedirectRecord` Eloquent models.

### Services

`SeoFields::$plugin` is gone. Resolve services from the container instead:

```php
// Before
SeoFields::$plugin->defaultsService->getDataBySite($site);

// After
app(DefaultsService::class)->getDataBySite($site);
```

`SeoFields::getInstance()->defaultsService` and the other service properties still work.

### Registering custom elements

The register-element event is now a Laravel event:

```php
// Before
Event::on(SeoFields::class, SeoFields::EVENT_SEOFIELDS_REGISTER_ELEMENT, function (RegisterSeoElementEvent $event) {
    $event->elements[] = Product::class;
});

// After
use Illuminate\Support\Facades\Event;
use studioespresso\seofields\Events\RegisterSeoElementEvent;

Event::listen(fn (RegisterSeoElementEvent $event) => $event->elements[] = Product::class);
```

### Config file

The config file moves with Craft 6's config folder:

| Before | After |
| --- | --- |
| `config/seo-fields.php` | `config/craft/seo-fields.php` |

### Removed

- Categories: Craft 6 only has categories through `craftcms/yii2-adapter`, so the SEO field's meta tags and the sitemap support entries only. Category templates no longer get meta tags from the `seo-fields` hook
- Commerce products in the sitemap
- The `sitemapPerSite` setting, deprecated since 5.1.0: sitemaps are always per site
- The Ether SEO migration (`php craft seo-fields/migrate/ether`)
- The Feed Me field type
- The Schema.org panel in the Yii debug toolbar

## Other changes

### Console commands

Console commands are now Artisan commands. The Craft 5 name still works as an alias, so existing scripts keep running.

| Before | After |
| --- | --- |
| `php craft seo-fields/migrate/fields` | `php artisan seo-fields:migrate-fields` |
