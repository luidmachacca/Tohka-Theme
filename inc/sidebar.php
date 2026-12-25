<?php
/**
 * Configuración de sidebars y widgets
 *
 * Aquí se registran los sidebars y widgets del tema.
 * Mantener este archivo modular.
 *
 * Reglas:
 * - Usar register_sidebar() para cada sidebar
 * - Definir HTML antes/después de widgets y títulos
 */
function tohka_widgets_init() {

    register_sidebar(array(
        'name'          => 'Sidebar Principal',
        'id'            => 'sidebar-1',
        'description'   => 'Widgets del sidebar principal',
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

}

add_action('widgets_init', 'tohka_widgets_init');