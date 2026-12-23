<?php

namespace Letsdeploy\StatamicBasecamp;

use Statamic\Facades\Cascade;
use Statamic\Facades\Collection;
use Statamic\Facades\Icon;
use Statamic\Providers\AddonServiceProvider;

class ServiceProvider extends AddonServiceProvider
{
    public function bootAddon()
    {
        // CP field labels/instructions are translated in the browser via the JS __() helper,
        // keyed by their English text against the active CP locale's JSON translations. Register
        // our Dutch strings (resources/lang/nl.json) so they get merged in when the locale is `nl`.
        $this->loadJsonTranslationsFrom(__DIR__.'/../resources/lang');

        // The `{{ svg }}` tag and the `icon` fieldtype's fontawesome set read the site's svg dir.
        Icon::register('fontawesome', resource_path('svg'));

        // Locations (with team) are an optional module. Templates check `has_locations` before
        // touching `{{ collection:locations }}`, which throws when the collection doesn't exist.
        Cascade::hydrated(fn ($cascade) => $cascade->set('has_locations', Collection::handleExists('locations')));
    }
}
