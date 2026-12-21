<?php

namespace studioespresso\seofields\tests;

use CraftCms\Cms\Plugin\Testing\PluginTestCase;
use CraftCms\Cms\User\Models\User;
use Illuminate\Routing\Route;
use Illuminate\Routing\RouteCollection;

/**
 * Boots Craft with the plugin installed and no `craftcms/yii2-adapter`, so these tests prove the plugin runs without it.
 */
abstract class TestCase extends PluginTestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite.database', ':memory:');
        $app['config']->set('cache.default', 'array');
        $app['config']->set('queue.default', 'sync');
    }

    protected function setUp(): void
    {
        parent::setUp();

        // PluginTestCase installs the plugin after Craft registered its catch-all routes, which would shadow the
        // plugin's routes. In a real app plugins load first; restore that order.
        $routes = $this->app['router']->getRoutes()->getRoutes();
        usort($routes, fn (Route $a, Route $b) => str_contains($a->uri(), '{any}') <=> str_contains($b->uri(), '{any}'));
        $collection = new RouteCollection;
        foreach ($routes as $route) {
            $collection->add($route);
        }
        $this->app['router']->setRoutes($collection);
    }

    protected function admin(): User
    {
        return User::query()->where('admin', true)->firstOrFail();
    }
}
