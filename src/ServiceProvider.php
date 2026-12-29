<?php

namespace Letsdeploy\StatamicBasecamp;

use DuncanMcClean\Cargo\Cargo;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Statamic\Contracts\Entries\Entry as EntryContract;
use Statamic\Facades\Blueprint;
use Statamic\Facades\Cascade;
use Statamic\Facades\Collection;
use Statamic\Facades\Entry;
use Statamic\Facades\Icon;
use Statamic\Facades\Site;
use Statamic\Facades\YAML;
use Statamic\Providers\AddonServiceProvider;
use Statamic\Statamic;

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
        $this->mergeConfigFrom($this->path('config/basecamp.php'), 'basecamp');
    }

    public function bootAddon(): void
    {
        $this
            ->bootViewFallback()
            ->bootFallbackBlueprints()
            ->bootSitePublishing()
            ->bootIconSet()
            ->bootReviewsFlag()
            ->bootBusinessProfiles()
            ->bootShop()
            ->bootSiteLanguage();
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
     * navigations, the slices collection and the page and slice blueprints. `--tag=basecamp-articles` adds a blog: the articles collection, its
     * blueprint and the Articles global. Neither overwrites a file that exists unless `--force` is passed.
     */
    private function bootSitePublishing(): self
    {
        $this->publishes([$this->path('stubs/site') => base_path()], 'basecamp-site');
        $this->publishes([$this->path('stubs/articles') => base_path()], 'basecamp-articles');

        return $this;
    }

    /**
     * `{{ collection:reviews }}` throws when the collection doesn't exist. It comes from the optional
     * letsdeploy/statamic-reviews addon, so the Reviews section checks `has_reviews` first. `has_map` tells the Map section whether
     * a MAPBOX_TOKEN is set, without exposing the token to views.
     */
    private function bootReviewsFlag(): self
    {
        Cascade::hydrated(function ($cascade) {
            $cascade->set('has_reviews', Collection::handleExists('reviews'));
            $cascade->set('has_map', filled(config('basecamp.mapbox.token')));
        });

        return $this;
    }

    /**
     * Every icon field picks from the `icons` set: the SVG files in the site's `resources/icons`. The
     * addon ships no icons, so without that folder the set is Statamic's own.
     */
    private function bootIconSet(): self
    {
        $directory = resource_path('icons');

        Icon::register('icons', is_dir($directory) ? $directory : statamic_path('resources/svg/icons'));

        return $this;
    }

    /**
     * How customers reach the business lives on the entries of the `business_profiles` collection.
     * `business_profile` is the one a page needs when it needs a single one: the profile being viewed,
     * otherwise the first in the collection's order. `has_business_profiles` guards the collection tag.
     */
    private function bootBusinessProfiles(): self
    {
        Cascade::hydrated(function ($cascade) {
            $exists = Collection::handleExists('business_profiles');

            $cascade->set('has_business_profiles', $exists);

            if (! $exists) {
                return;
            }

            $content = $cascade->content();

            $cascade->set(
                'business_profile',
                $content instanceof EntryContract && $content->collectionHandle() === 'business_profiles'
                    ? $content
                    : Entry::query()
                        ->where('collection', 'business_profiles')
                        ->where('site', Site::current()->handle())
                        ->where('published', true)
                        ->orderBy('order')
                        ->first()
            );
        });

        return $this;
    }

    /**
     * The Product section sells through the optional duncanmcclean/statamic-cargo addon, whose tags
     * only exist when it is installed: the section checks `has_shop` first. `shop` carries what the
     * buy box needs: whether prices include tax, and where the cart is (the site's route named
     * `cart`, else Cargo's checkout route).
     */
    private function bootShop(): self
    {
        Cascade::hydrated(function ($cascade) {
            $installed = class_exists(Cargo::class);

            $cascade->set('has_shop', $installed);

            if (! $installed) {
                return;
            }

            $checkout = (string) config('statamic.cargo.routes.checkout', 'checkout');

            $cascade->set('shop', [
                'prices_include_tax' => (bool) config('statamic.cargo.taxes.price_includes_tax'),
                'cart_url' => match (true) {
                    Route::has('cart') => route('cart'),
                    Route::has($checkout) => route($checkout),
                    default => null,
                },
            ]);
        });

        return $this;
    }

    /**
     * Statamic sets the site's language only on its own front-end route. A 404 from any other route
     * (a missing Glide image, for one) renders the same layout, so it gets the language here.
     */
    private function bootSiteLanguage(): self
    {
        Cascade::hydrated(function () {
            if (! Statamic::isCpRoute()) {
                app()->setLocale(Site::current()->lang());
            }
        });

        return $this;
    }

    private function path(string $path): string
    {
        return dirname(__DIR__).'/'.$path;
    }
}
