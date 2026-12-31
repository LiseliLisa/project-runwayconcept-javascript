<?php

if (!defined('ABSPATH')) {
    exit;
}

// Shared LSZH scripts and styles
function ivao_enqueue_lszh_assets() {
    wp_enqueue_script(
        'ivao-runwayconcept-index',
        IVAO_RC_URL . 'Services/lszh_index.js',
        [],
        IVAO_RC_VERSION,
        true
    );

    wp_enqueue_style(
        'ivao-runwayconcept-main',
        IVAO_RC_URL . 'Public/styles/main.css',
        [],
        IVAO_RC_VERSION
    );
}

// LSZH METAR
add_shortcode('runwayconcept-lszh-metar', function () {
    wp_enqueue_script(
        'ivao-runwayconcept-lszh-metar',
        IVAO_RC_URL . 'Airports/LSZH/lszh_metar.js',
        [],
        IVAO_RC_VERSION,
        true
    );

    ivao_enqueue_lszh_assets();

    return '<div class="runwayconcept">
                <p class="runwayconcept" id="lszh-metar">
                    Loading METAR...
                </p>
            </div>';
});

// LSZH Wind
add_shortcode('runwayconcept-lszh-wind', function () {
    wp_enqueue_script(
        'ivao-runwayconcept-lszh-wind',
        IVAO_RC_URL . 'Airports/LSZH/lszh_wind.js',
        [],
        IVAO_RC_VERSION,
        true
    );

    ivao_enqueue_lszh_assets();

    return '<div class="runwayconcept">
                <p class="runwayconcept" id="lszh-wind">
                    Loading wind...
                </p>
            </div>';
});

// LSZH Runway Concept
add_shortcode('runwayconcept-lszh-concept', function () {
    wp_enqueue_script(
        'ivao-runwayconcept-lszh-concept',
        IVAO_RC_URL . 'Airports/LSZH/lszh_concept.js',
        [],
        IVAO_RC_VERSION,
        true
    );

    ivao_enqueue_lszh_assets();

    return '<div class="runwayconcept">
                <p class="runwayconcept" id="lszh-concept">
                    Loading runway concept...
                </p>
            </div>';
});

// LSZH Overview
add_shortcode('runwayconcept-lszh-overview', function () {
    wp_enqueue_script(
        'ivao-runwayconcept-lszh-overview',
        IVAO_RC_URL . 'Airports/LSZH/lszh_overview.js',
        [],
        IVAO_RC_VERSION,
        true
    );

    ivao_enqueue_lszh_assets();

    wp_enqueue_style(
        'ivao-runwayconcept-overview',
        IVAO_RC_URL . 'Public/styles/lszh_overview.css',
        ['ivao-runwayconcept-main'],
        IVAO_RC_VERSION
    );

    return file_get_contents(
        IVAO_RC_PATH . 'Templates/LSZH/lszh_overview.html'
    );
});