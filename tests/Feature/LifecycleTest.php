<?php

namespace Webrek\FeatureFlags\Tests\Feature;

use Webrek\FeatureFlags\Contracts\Store;
use Webrek\FeatureFlags\FeatureDefinition;
use Webrek\FeatureFlags\FeatureManager;
use Webrek\FeatureFlags\Tests\TestCase;

class LifecycleTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('feature-flags.default', 'array');
    }

    public function test_dashboard_is_disabled_by_default(): void
    {
        $this->get('/feature-flags')->assertNotFound();
        $this->post('/feature-flags')->assertNotFound();
        $this->assertFalse($this->app['router']->has('feature-flags.toggle'));
    }

    public function test_new_scope_sees_a_flag_changed_outside_the_manager(): void
    {
        $first = $this->app->make(FeatureManager::class);
        $first->create('beta');
        $this->assertTrue($first->active('beta', 'user:1'));

        $this->app->make(Store::class)->put(new FeatureDefinition('beta', false));
        $this->app->forgetScopedInstances();
        $second = $this->app->make(FeatureManager::class);

        $this->assertNotSame($first, $second);
        $this->assertFalse($second->active('beta', 'user:1'));
    }
}
