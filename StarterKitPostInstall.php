<?php

use Illuminate\Support\ServiceProvider;

class StarterKitPostInstall
{
    public function handle($console): void
    {
        // The one thing a plain file copy can't do: list the kit's provider in bootstrap/providers.php.
        // Laravel's own helper (what `make:provider` uses); running it twice changes nothing.
        ServiceProvider::addProviderToBootstrapFile('App\\Providers\\BasecampServiceProvider');
    }
}
