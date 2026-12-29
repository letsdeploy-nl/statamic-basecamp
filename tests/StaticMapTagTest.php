<?php

namespace Letsdeploy\StatamicBasecamp\Tests;

use Statamic\Facades\Antlers;

class StaticMapTagTest extends TestCase
{
    private function render(string $tag): string
    {
        return (string) Antlers::parse('{{ '.$tag.' }}', [], trusted: true);
    }

    public function test_it_builds_a_static_image_address_from_the_coordinates(): void
    {
        config(['basecamp.mapbox.token' => 'pk.test', 'basecamp.mapbox.style' => 'mapbox://styles/acme/abc123']);

        $this->assertSame(
            'https://api.mapbox.com/styles/v1/acme/abc123/static/-4.8824,36.5101,13,0/1200x500@2x?access_token=pk.test',
            $this->render('static_map latitude="36.5101" longitude="-4.8824" zoom="13" width="1200" height="500"')
        );
    }

    public function test_it_renders_nothing_without_a_token_or_coordinates(): void
    {
        config(['basecamp.mapbox.token' => null]);
        $this->assertSame('', $this->render('static_map latitude="36.5" longitude="-4.8"'));

        config(['basecamp.mapbox.token' => 'pk.test']);
        $this->assertSame('', $this->render('static_map'));
    }

    public function test_directions_open_the_coordinates_in_google_maps(): void
    {
        $this->assertSame(
            'https://www.google.com/maps/search/?api=1&query=36.5101,-4.8824',
            $this->render('static_map:directions latitude="36.5101" longitude="-4.8824"')
        );
    }
}
