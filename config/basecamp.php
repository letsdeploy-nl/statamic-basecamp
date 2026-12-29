<?php

return [

    /*
     * The Map section shows a picture drawn by Mapbox. The token and, optionally, the map style
     * come from the site's .env: MAPBOX_TOKEN and MAPBOX_STYLE (`mapbox/streets-v12`, or the
     * `mapbox://styles/user/id` address Mapbox Studio shows).
     */
    'mapbox' => [
        'token' => env('MAPBOX_TOKEN'),
        'style' => env('MAPBOX_STYLE', 'mapbox/streets-v12'),
    ],

];
