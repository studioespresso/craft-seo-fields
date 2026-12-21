<?php

namespace studioespresso\seofields\tests\Feature;

use CraftCms\Cms\Support\Facades\Sites;
use studioespresso\seofields\Models\DefaultsRecord;
use studioespresso\seofields\Models\NotFoundRecord;
use studioespresso\seofields\Models\RedirectRecord;
use studioespresso\seofields\Settings;
use studioespresso\seofields\tests\TestCase;

class PluginTest extends TestCase
{
    public function test_yii_is_not_loaded(): void
    {
        $this->assertFalse(class_exists('Yii', false));
        $this->assertFalse(class_exists('CraftCms\Yii2Adapter\Yii2ServiceProvider'));
    }

    public function test_install_creates_defaults_with_robots_txt(): void
    {
        $defaults = DefaultsRecord::query()->where('siteId', Sites::getPrimarySite()->id)->firstOrFail();

        $this->assertTrue((bool) $defaults->enableRobots);
        $this->assertStringContainsString('User-agent', (string) $defaults->robots);
    }

    public function test_robots_txt(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=utf-8')
            ->assertSee('User-agent');
    }

    public function test_sitemap_without_sections_is_a_404(): void
    {
        $this->get('/sitemap.xml')->assertNotFound();
    }

    public function test_404s_are_logged(): void
    {
        $this->get('/does-not-exist')->assertNotFound();
        $this->get('/does-not-exist')->assertNotFound();

        $this->assertSame(2, NotFoundRecord::query()->where('urlPath', '/does-not-exist')->value('counter'));
    }

    public function test_exact_redirect(): void
    {
        RedirectRecord::query()->create(['pattern' => '/old', 'sourceMatch' => 'path', 'redirect' => '/new', 'matchType' => 'exact', 'method' => 301]);

        $this->get('/old')->assertStatus(301)->assertRedirect('/new');
    }

    public function test_path_without_params_redirect_keeps_the_query_string(): void
    {
        RedirectRecord::query()->create(['pattern' => '/old', 'sourceMatch' => 'pathWithoutParams', 'redirect' => '/new', 'matchType' => 'exact', 'method' => 301]);

        $this->get('/old?page=2')->assertStatus(301)->assertRedirect('/new?page=2');
    }

    public function test_regex_redirect(): void
    {
        RedirectRecord::query()->create(['pattern' => '^/blog/(.*)$', 'sourceMatch' => 'path', 'redirect' => '/news/$1', 'matchType' => 'regexMatch', 'method' => 302]);

        $this->get('/blog/my-post')->assertStatus(302)->assertRedirect(url('/news/my-post'));
    }

    public function test_cp_screens_render(): void
    {
        $this->actingAs($this->admin());

        NotFoundRecord::query()->create(['siteId' => Sites::getPrimarySite()->id, 'fullUrl' => 'https://localhost/gone', 'urlPath' => '/gone', 'counter' => 1, 'dateLastHit' => now()]);
        RedirectRecord::query()->create(['pattern' => '/old', 'sourceMatch' => 'path', 'redirect' => '/new', 'matchType' => 'exact', 'method' => 301]);

        foreach (['defaults', 'not-found', 'not-found?display=handled', 'redirects', 'redirects/new', 'schema', 'robots', 'sitemap'] as $screen) {
            $this->get("/admin/seo-fields/$screen")->assertOk();
        }
    }

    public function test_redirect_can_be_saved_from_the_cp(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/seo-fields/redirects/new', [
            'siteId' => '0',
            'pattern' => 'old-page',
            'sourceMatch' => 'path',
            'redirect' => '/new-page',
            'matchType' => 'exact',
            'method' => '301',
        ])->assertRedirect();

        $redirect = RedirectRecord::query()->sole();
        $this->assertSame('/old-page', $redirect->pattern);
        $this->assertNull($redirect->siteId);
    }

    public function test_cp_screens_need_permission(): void
    {
        $this->get('/admin/seo-fields/redirects')->assertRedirect();
    }

    public function test_settings_page_renders_and_saves(): void
    {
        $this->actingAs($this->admin());

        $this->get('/admin/settings/plugins/seo-fields')->assertOk();

        // Laravel turns empty inputs into null; the string settings must survive that
        $this->post('/admin/settings/plugins/seo-fields', [
            'settings' => ['pluginLabel' => '', 'titleSeperator' => '', 'createRedirectForUriChange' => '0'],
        ])->assertRedirect();

        $settings = app(Settings::class);
        $this->assertSame('', $settings->pluginLabel);
        $this->assertSame('', $settings->titleSeperator);
        $this->assertFalse($settings->createRedirectForUriChange);
    }
}
