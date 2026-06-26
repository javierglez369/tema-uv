<?php

function mi_portfolio_files(){

    wp_enqueue_style('bootstrap-css',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
    array(),
    '5.3.3'
    );

    //Cargar la hoja de estilos base
    wp_enqueue_style('mi_portfolio_main_styles', get_stylesheet_uri(),
    array('bootstrap-css'),
    wp_get_theme()->get('Version'));

    wp_enqueue_script(
    'bootstrap-bundle',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
    array(),
    '5.3.3',
    true);

    wp_enqueue_script(
    'script-tema',
    get_theme_file_uri('/js/app.js'),
    array('bootstrap-bundle'),
    '1.0',
    true);
    
}

add_action('wp_enqueue_scripts','mi_portfolio_files');

function mi_portfolio_features(){
    register_nav_menu('headerMenuLocation','Ubicación del Menú de Encabezado');
    add_theme_support('title-tag');
}


add_action('after_setup_theme','mi_portfolio_features');

/*
 * FILTRO: Inyección de clases Bootstrap en el menú de navegación
 * ===============================================================
 * WordPress genera los <li> del menú con sus propias clases (menu-item,
 * current-menu-item, etc.). Para que Bootstrap los estilice correctamente
 * como parte de una navbar, cada <li> necesita la clase "nav-item".
 *
 * Este filtro recorre los objetos del menú antes de renderizarlos
 * y agrega "nav-item" a las clases de cada elemento. Es la forma
 * estándar de WordPress para modificar el output del menú sin
 * alterar la lógica de registro ni de wp_nav_menu().
 *
 * La clase "nav-link" en los <a> se inyecta via CSS (style.css)
 * apuntando a .navbar-nav li a directamente.
 */
function mi_portfolio_nav_bootstrap_classes( $items ) {
    foreach ( $items as $item ) {
        // Agregar 'nav-item' a cada elemento <li> del menú
        $item->classes[] = 'nav-item';
    }
    return $items;
}
add_filter( 'wp_nav_menu_objects', 'mi_portfolio_nav_bootstrap_classes' );

/*
 * FILTRO: Clase "nav-link" en los enlaces del menú
 * ==================================================
 * Bootstrap requiere que el <a> dentro de cada nav-item
 * tenga la clase "nav-link". WordPress no la agrega por defecto.
 * Este filtro usa una expresión regular para insertar la clase
 * en el atributo class del <a> que genera el menú.
 */
function mi_portfolio_nav_link_class( $atts, $item, $args ) {
    if ( isset( $args->menu_class ) && str_contains( $args->menu_class, 'navbar-nav' ) ) {
        $atts['class'] = isset( $atts['class'] ) ? $atts['class'] . ' nav-link' : 'nav-link';
    }
    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'mi_portfolio_nav_link_class', 10, 3 );

?>