<?php
/*
Plugin Name: IVAO Switzerland Runway Concept
Description: Runway concept tool for IVAO Switzerland.
Author: Lisa Fiechter
Version: 1.0.0
*/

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

add_shortcode('runwayconcept-lszh-metar', function () {
    wp_enqueue_script(
        'ivao-runwayconcept-lszh-metar',
        plugin_dir_url(__FILE__) . 'Airports/LSZH/lszh_metar.js',
        [],
        '1.0.0',
        true
    );
    wp_enqueue_script(
                    'ivao-runwayconcept-index',
                    plugin_dir_url(__FILE__) . 'lszh_index.js',
                    [],
                    '1.0.0',
                    true
                );

    wp_enqueue_style(
        'ivao-runwayconcept',
        plugin_dir_url(__FILE__) . 'main.css'
    );

    return '<div class="runwayconcept">
                <p class="runwayconcept" id="lszh-metar">Loading METAR...</p>
            </div>';
});

add_shortcode('runwayconcept-lszh-wind', function () {
    wp_enqueue_script(
        'ivao-runwayconcept-lszh-wind',
        plugin_dir_url(__FILE__) . 'Airports/LSZH/lszh_wind.js',
        [],
        '1.0.0',
        true
    );
    wp_enqueue_script(
                    'ivao-runwayconcept-index',
                    plugin_dir_url(__FILE__) . 'lszh_index.js',
                    [],
                    '1.0.0',
                    true
                );

    wp_enqueue_style(
        'ivao-runwayconcept',
        plugin_dir_url(__FILE__) . 'main.css'
    );

    return '<div class="runwayconcept">
                <p class="runwayconcept" id="lszh-wind">Loading wind...</p>
            </div>';
});

add_shortcode('runwayconcept-lszh-concept', function () {
    wp_enqueue_script(
        'ivao-runwayconcept-lszh-concept',
        plugin_dir_url(__FILE__) . 'Airports/LSZH/lszh_concept.js',
        [],
        '1.0.0',
        true
    );
    wp_enqueue_script(
                'ivao-runwayconcept-index',
                plugin_dir_url(__FILE__) . 'lszh_index.js',
                [],
                '1.0.0',
                true
            );

    wp_enqueue_style(
        'ivao-runwayconcept',
        plugin_dir_url(__FILE__) . 'main.css'
    );

    return '<div class="runwayconcept">
                <p class="runwayconcept" id="lszh-concept">Loading runway concept...</p>
            </div>';
});

add_shortcode('runwayconcept-lszh-overview', function () {
    wp_enqueue_script(
        'ivao-runwayconcept-lszh-overview',
        plugin_dir_url(__FILE__) . 'Airports/LSZH/lszh_overview.js',
        [],
        '1.0.0',
        true
    );
    wp_enqueue_script(
                    'ivao-runwayconcept-index',
                    plugin_dir_url(__FILE__) . 'lszh_index.js',
                    [],
                    '1.0.0',
                    true
                );

    wp_enqueue_style(
        'ivao-runwayconcept',
        plugin_dir_url(__FILE__) . 'main.css'
    );

    return '<div class="runwayconcept" id="lszh-overview">
                <p class="runwayconcept" id="lszh-overview-metar">Loading metar...</p>
                <p class="runwayconcept" id="lszh-overview-infos">Loading infos...</p>
                <p class="runwayconcept" id="lszh-overview-concept">Loading runway concept...</p>
            </div>';
});