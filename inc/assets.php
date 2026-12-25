<?php
/**
 * Carga de estilos y scripts del tema
 *
 * Aquí se registran y encolan todos los assets.
 * Mantener este archivo modular.
 *
 * Reglas:
 * - CSS siempre en head
 * - JS preferiblemente en footer
 * - Usar filemtime() para evitar cache
 */

function tokha_assets() {

    /**
     * =========================
     *  ESTILOS
     * =========================
     */

    // cargando hojas de estilos 

    $css_files = array('ani'); // Agrega aquí los nombres de tus archivos CSS sin la extensión

        foreach ($css_files as $file) {

            wp_enqueue_style(
                'tohka-' . $file, // handle único
                get_template_directory_uri() . "/assets/css/{$file}.css",
                array(),          // sin dependencias
                '1.0',            // versión fija
                'all'
            );

        }
    
    /**
     *  Hoja de estilos principal (style.css) pero comentada por ahora, ya que no se está usando.  
     * wp_enqueue_style(
     * 'tohka-style',
     * get_template_directory_uri() . '/style.css',
     * array(),
     * '1.0',
     * 'all'
     * );
     */ 



    /**
     * =========================
     *  SCRIPTS
     * =========================
     */

    // Script principal (cargado en footer)
    wp_enqueue_script(
        'tokha-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        filemtime(get_template_directory() . '/assets/js/main.js'),
        true
    );

}

add_action('wp_enqueue_scripts', 'tokha_assets');