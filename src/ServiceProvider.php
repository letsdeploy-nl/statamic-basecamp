<?php

namespace Letsdeploy\StatamicBasecamp;

use Illuminate\Support\Facades\View;
use Statamic\Facades\Blueprint;
use Statamic\Facades\Cascade;
use Statamic\Facades\Collection;
use Statamic\Facades\YAML;
use Statamic\Providers\AddonServiceProvider;

class ServiceProvider extends AddonServiceProvider
{
    /** Fieldsets are imported as `basecamp::core.button`; a site overrides one in `resources/fieldsets/vendor/basecamp/`. */
    protected $fieldsetNamespace = 'basecamp';

    protected $viewNamespace = 'basecamp';

    /** Blueprint groups a site overrides with a file at the normal path (`resources/blueprints/globals/brand.yaml`). */
    private const FALLBACK_BLUEPRINTS = ['globals', 'navigation'];

    /**
     * One JSON file per language, for the front end and the control panel alike. Registered here and not
     * in `bootAddon`: Statamic translates a string while it boots, which loads the JSON lines for the
     * locale, and a path added after that is never read.
     */
    public function register(): void
    {
        parent::register();

        $this->loadJsonTranslationsFrom($this->path('lang'));
    }

    public function bootAddon(): void
    {
        $this
            ->bootViewFallback()
            ->bootFallbackBlueprints()
            ->bootSitePublishing()
            ->bootReviewsFlag();
    }

    /**
     * The addon's views are searched after the site's own, under the same plain paths: a file at the
     * same path in the site's `resources/views` replaces the addon's.
     */
    private function bootViewFallback(): self
    {
        View::addLocation($this->path('resources/views'));

        return $this;
    }

    /**
     * Each globals and navigation blueprint is a fallback for a missing site file. Collection blueprints
     * have no such hook (Statamic lists them from the site's folder), so those are published instead.
     */
    private function bootFallbackBlueprints(): self
    {
        foreach (self::FALLBACK_BLUEPRINTS as $group) {
            foreach (glob($this->path("resources/blueprints/{$group}/*.yaml")) as $file) {
                Blueprint::setFallback(
                    $group.'.'.basename($file, '.yaml'),
                    fn () => Blueprint::make()->setContents(YAML::file($file)->parse())
                );
            }
        }

        return $this;
    }

    /**
     * What has to live in the site. `vendor:publish --tag=basecamp-site` copies the global sets, the
     * navigations, the slices collection and the page and slice blueprints. It does not overwrite a
     * file that exists unless `--force` is passed.
     */
    private function bootSitePublishing(): self
    {
        $this->publishes([$this->path('stubs/site') => base_path()], 'basecamp-site');

        return $this;
    }

    /**
     * `{{ collection:reviews }}` throws when the collection doesn't exist. It comes from the optional
     * letsdeploy/statamic-reviews addon, so the Reviews section checks `has_reviews` first.
     */
    private function bootReviewsFlag(): self
    {
        Cascade::hydrated(fn ($cascade) => $cascade->set('has_reviews', Collection::handleExists('reviews')));

        return $this;
    }

    private function path(string $path): string
    {
        return dirname(__DIR__).'/'.$path;
    }
}
