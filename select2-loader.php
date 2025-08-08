<?php
/**
 * Plugin Name: Select2 Loader (Local)
 * Description: Lädt Select2 lokal aus dem Pluginverzeichnis (CSS & JS).
 * Version: 1.0
 * Author: Forge12 Interactive GmbH
 */

if (!defined('ABSPATH')) exit; // Sicherheitscheck

add_action('wp_enqueue_scripts', function () {
    $plugin_url = plugin_dir_url(__FILE__);

    // Registrieren
    wp_register_style(
        'select2-css',
        $plugin_url . 'assets/css/select2.min.css',
        [],
        '4.1.0'
    );

    wp_register_script(
        'select2-js',
        $plugin_url . 'assets/js/select2.min.js',
        ['jquery'],
        '4.1.0',
        true
    );

    // Enqueue
    wp_enqueue_style('select2-css');
    wp_enqueue_script('select2-js');
});
