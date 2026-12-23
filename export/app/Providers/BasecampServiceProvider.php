<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Statamic\Facades\Cascade;
use Statamic\Facades\Collection;

class BasecampServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // `{{ collection:reviews }}` throws when the collection doesn't exist. It comes from the optional
        // letsdeploy/statamic-reviews addon, so the Reviews section checks `has_reviews` first.
        Cascade::hydrated(fn ($cascade) => $cascade->set('has_reviews', Collection::handleExists('reviews')));
    }
}
