<?php

if (!defined('ABSPATH')) {
    exit;
}

// Shared LSGG scripts and styles
function ivao_enqueue_lsgg_assets() {
    wp_enqueue_script(
        'ivao-runwayconcept-index',
        IVAO_RC_URL . 'Services/lsgg_index.js',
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

// LSGG METAR
add_shortcode('runwayconcept-lsgg-metar', function () {
    ivao_enqueue_lsgg_assets();
    wp_enqueue_script(
        'ivao-runwayconcept-lsgg-metar',
        IVAO_RC_URL . 'Airports/LSGG/lsgg_metar.js',
        [],
        IVAO_RC_VERSION,
        true
    );

    return file_get_contents(
                    IVAO_RC_PATH . 'Templates/LSGG/lsgg_metar.html'
                );
});

// LSGG Wind
add_shortcode('runwayconcept-lsgg-wind', function () {
    ivao_enqueue_lsgg_assets();
    wp_enqueue_script(
        'ivao-runwayconcept-lsgg-wind',
        IVAO_RC_URL . 'Airports/LSGG/lsgg_wind.js',
        [],
        IVAO_RC_VERSION,
        true
    );

    return file_get_contents(
                IVAO_RC_PATH . 'Templates/LSGG/lsgg_wind.html'
            );
});

// LSGG Runway Concept
add_shortcode('runwayconcept-lsgg-concept', function () {
    ivao_enqueue_lsgg_assets();
    wp_enqueue_script(
        'ivao-runwayconcept-lsgg-concept',
        IVAO_RC_URL . 'Airports/LSGG/lsgg_concept.js',
        [],
        IVAO_RC_VERSION,
        true
    );

    return file_get_contents(
            IVAO_RC_PATH . 'Templates/LSGG/lsgg_concept.html'
        );
});

// LSGG Overview
add_shortcode('runwayconcept-lsgg-overview', function () {
    ivao_enqueue_lsgg_assets();
    wp_enqueue_script(
        'ivao-runwayconcept-lsgg-overview',
        IVAO_RC_URL . 'Airports/LSGG/lsgg_overview.js',
        [],
        IVAO_RC_VERSION,
        true
    );

    wp_enqueue_style(
        'ivao-runwayconcept-overview',
        IVAO_RC_URL . 'Public/styles/lsgg_overview.css',
        ['ivao-runwayconcept-main'],
        IVAO_RC_VERSION
    );

    return file_get_contents(
        IVAO_RC_PATH . 'Templates/LSGG/lsgg_overview.html'
    );
});