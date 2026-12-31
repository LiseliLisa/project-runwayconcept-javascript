<?php

if (!defined('ABSPATH')) {
    exit;
}

add_action('rest_api_init', function () {
    register_rest_route('runwayconcept/v1', '/metar/(?P<airport>[A-Z]{4})', [
        'methods' => 'GET',
        'callback' => 'ivao_get_metar',
        'permission_callback' => '__return_true'
    ]);
});

function ivao_get_metar($request) {
    $airport = $request['airport'];

    if (!in_array($airport, ['LSZH', 'LSGG'], true)) {
        return new WP_Error(
            'invalid_airport',
            'Airport not supported',
            ['status' => 400]
        );
    }

    $cache_key = 'ivao_metar_' . $airport;
    $cached = get_transient($cache_key);

    if ($cached !== false) {
        return rest_ensure_response($cached);
    }

    $url = 'https://aviationweather.gov/api/data/metar?ids='
        . $airport . '&format=json';

    $response = wp_remote_get($url, ['timeout' => 10]);

    if (is_wp_error($response)) {
        return new WP_Error(
            'api_error',
            'Unable to retrieve METAR',
            ['status' => 502]
        );
    }

    if (wp_remote_retrieve_response_code($response) !== 200) {
        return new WP_Error(
            'api_error',
            'METAR API unavailable',
            ['status' => 502]
        );
    }

    $data = json_decode(
        wp_remote_retrieve_body($response),
        true
    );

    if (empty($data[0])) {
        return new WP_Error(
            'no_metar',
            'No METAR available',
            ['status' => 404]
        );
    }

    set_transient($cache_key, $data[0], 120);

    return rest_ensure_response($data[0]);
}