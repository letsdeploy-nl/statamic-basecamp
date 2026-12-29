<?php

namespace Letsdeploy\StatamicBasecamp\Tags;

use Statamic\Tags\Tags;

class StaticMap extends Tags
{
    protected static $handle = 'static_map';

    /** The Static Images API returns at most 1280 pixels a side (doubled by `@2x`). */
    private const MAX_SIDE = 1280;

    /**
     * {{ static_map :latitude="latitude" :longitude="longitude" :zoom="zoom" width="1200" height="500" }}
     *
     * The address of a map picture centred on the coordinates, drawn by Mapbox's Static Images API.
     * Empty without coordinates or without a MAPBOX_TOKEN, so the view can render nothing.
     */
    public function index(): string
    {
        $token = (string) config('basecamp.mapbox.token');
        [$latitude, $longitude] = $this->coordinates();

        if ($token === '' || $latitude === null) {
            return '';
        }

        $zoom = max(0, min(22, (float) ($this->params->get('zoom') ?: 13)));
        $width = max(1, min(self::MAX_SIDE, (int) $this->params->get('width', 1200)));
        $height = max(1, min(self::MAX_SIDE, (int) $this->params->get('height', 500)));

        return sprintf(
            'https://api.mapbox.com/styles/v1/%s/static/%s,%s,%s,0/%dx%d@2x?access_token=%s',
            $this->style(),
            $longitude,
            $latitude,
            $zoom,
            $width,
            $height,
            rawurlencode($token)
        );
    }

    /**
     * {{ static_map:directions :latitude="latitude" :longitude="longitude" }}
     *
     * The address that opens the same coordinates in Google Maps.
     */
    public function directions(): string
    {
        [$latitude, $longitude] = $this->coordinates();

        return $latitude === null ? '' : "https://www.google.com/maps/search/?api=1&query={$latitude},{$longitude}";
    }

    /** @return array{0: ?float, 1: ?float} */
    private function coordinates(): array
    {
        $latitude = $this->params->get('latitude');
        $longitude = $this->params->get('longitude');

        if (! is_numeric($latitude) || ! is_numeric($longitude)) {
            return [null, null];
        }

        return [round((float) $latitude, 6), round((float) $longitude, 6)];
    }

    /** `mapbox://styles/user/id` and `user/id` both become `user/id`. */
    private function style(): string
    {
        $style = (string) config('basecamp.mapbox.style');
        $style = preg_replace('#^mapbox://styles/#', '', $style);

        return preg_match('#^[\w-]+/[\w-]+$#', $style) ? $style : 'mapbox/streets-v12';
    }
}
