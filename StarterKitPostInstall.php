<?php

use Illuminate\Support\ServiceProvider;

class StarterKitPostInstall
{
    /** The npm packages the kit's stylesheet and scripts import. */
    private const NPM_DEPENDENCIES = [
        '@alpinejs/collapse' => '^3.14',
        '@alpinejs/focus' => '^3.14',
        'alpinejs' => '^3.14',
        'embla-carousel' => '^8.6',
        'embla-carousel-autoplay' => '^8.6',
        'gsap' => '^3.12',
    ];

    public function handle($console): void
    {
        // The two things a plain file copy can't do, both additive and safe to run twice.
        // 1. List the kit's provider in bootstrap/providers.php (Laravel's own helper, as `make:provider` uses).
        ServiceProvider::addProviderToBootstrapFile('App\\Providers\\BasecampServiceProvider');

        // 2. Add the npm packages to the site's package.json, leaving its own tooling and versions alone.
        $this->addNpmDependencies(base_path('package.json'));

        $console->line('Run "npm install && npm run build" to compile the kit\'s CSS and JS.');
    }

    private function addNpmDependencies(string $path): void
    {
        if (! file_exists($path)) {
            return;
        }

        $package = json_decode(file_get_contents($path), true);

        if (! is_array($package)) {
            return;
        }

        $package['dependencies'] = ($package['dependencies'] ?? []) + self::NPM_DEPENDENCIES;
        ksort($package['dependencies']);

        file_put_contents($path, json_encode($package, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL);
    }
}
