<?php
/**
 * Setup del tema TOKHA
 *
 * Aquí se configuran las características base del tema:
 * - Soporte para título dinámico
 * - Soporte para imágenes destacadas
 * - Soporte HTML5
 * - Compatibilidad con constructores (Elementor, etc.)
 *
 * Se ejecuta en el hook after_setup_theme.
 */

function tokha_setup() {

    /**
     * Permite que WordPress controle el <title>
     */
    add_theme_support('title-tag');

    /**
     * Habilita imágenes destacadas en posts y páginas
     */
    add_theme_support('post-thumbnails');

    /**
     * Mejora compatibilidad con HTML5
     */
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption'
    ));

    /**
     * Soporte para bloques alineados (Gutenberg / Elementor)
     */
    add_theme_support('align-wide');
    

    register_nav_menus(
        array(
        'primary' => __('Menú Principal', 'tokha'),
    ));

}

add_action('after_setup_theme', 'tokha_setup');