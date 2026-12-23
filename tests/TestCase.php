<?php

namespace Letsdeploy\StatamicBasecamp\Tests;

use Letsdeploy\StatamicBasecamp\ServiceProvider;
use Statamic\Addons\Manifest;
use Statamic\Testing\AddonTestCase;

abstract class TestCase extends AddonTestCase
{
    protected string $addonServiceProvider = ServiceProvider::class;

    protected function getPackageProviders($app)
    {
        // The article fieldset uses spatie's `responsive` fieldtype, so boot
        // that addon too — entries can't be augmented without it.
        return array_merge(parent::getPackageProviders($app), [
            \Spatie\ResponsiveImages\ServiceProvider::class,
        ]);
    }

    protected function getEnvironmentSetUp($app)
    {
        parent::getEnvironmentSetUp($app);

        // AddonTestCase writes a manifest containing only the addon under
        // test; a Statamic addon provider won't boot without its entry.
        $app->make(Manifest::class)->manifest['spatie/statamic-responsive-images'] = [
            'id' => 'spatie/statamic-responsive-images',
            'slug' => null,
            'version' => 'dev-main',
            'namespace' => 'Spatie\\ResponsiveImages',
            'autoload' => 'src',
            'provider' => \Spatie\ResponsiveImages\ServiceProvider::class,
        ];
    }
}
