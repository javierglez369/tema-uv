<?php

get_header();

/*
 * PAGE.PHP — Plantilla para páginas estáticas de WordPress
 * ==========================================================
 * Se usa para mostrar páginas creadas en "Páginas" del admin de WordPress
 * (no entradas del blog). Ejemplos: Acerca de, Contacto, Servicios.
 *
 * Lógica existente (sin cambios):
 * - wp_get_post_parent_id(): detecta si la página actual tiene una página padre.
 * - get_pages(['child_of' => ...]): obtiene las subpáginas de la página actual.
 * - wp_list_pages(): genera el listado de subpáginas en el sidebar.
 *
 * Estructura Bootstrap añadida:
 * - main.container.py-5: área principal centrada
 * - .row: fila del sistema de grilla Bootstrap
 * - .col-lg-3: sidebar (visible en pantallas >= 992px)
 * - .col-lg-9 / .col-12: columna principal (con o sin sidebar)
 */
?>

<main class="container py-5">

    <?php while ( have_posts() ) : the_post(); ?>

        <?php
        /*
         * Detecta si la página tiene padre.
         * wp_get_post_parent_id() devuelve el ID del padre, o 0 si no tiene.
         */
        $the_parent = wp_get_post_parent_id( get_the_ID() );

        /*
         * Detecta si la página tiene subpáginas hijas.
         * get_pages() con 'child_of' devuelve array de páginas hijas.
         */
        $tiene_paginas = get_pages( array( 'child_of' => get_the_ID() ) );

        /*
         * Determina si debe mostrarse el sidebar de navegación:
         * aparece cuando la página tiene padre O tiene hijas.
         */
        $mostrar_sidebar = $the_parent || $tiene_paginas;
        ?>

        <div class="row g-4">

            <?php if ( $mostrar_sidebar ) :
                /*
                 * Si hay jerarquía de páginas, el layout es de 2 columnas:
                 * sidebar (col-lg-3) + contenido (col-lg-9).
                 * En pantallas pequeñas, ambas columnas ocupan el 100%.
                 */
                $find_children_of = $the_parent ? $the_parent : get_the_ID();
                $titulo_grupo     = $the_parent ? get_the_title( $the_parent ) : get_the_title();
            ?>

                <!--
                    SIDEBAR DE NAVEGACIÓN — Solo visible cuando hay jerarquía de páginas
                    =====================================================================
                    Clases Bootstrap: col-lg-3 (3 de 12 columnas en pantallas grandes)
                    Clases del tema: page-links, page-links__title, min-list (style.css)
                -->
                <aside class="col-lg-3">
                    <div class="page-links">
                        <h2 class="page-links__title">
                            <a href="<?php echo esc_url( get_permalink( $find_children_of ) ); ?>">
                                <?php echo esc_html( $titulo_grupo ); ?>
                            </a>
                        </h2>
                        <!--
                            wp_list_pages() genera <li><a> automáticamente.
                            Se inyecta dentro del <ul class="min-list"> del tema.
                        -->
                        <ul class="min-list">
                            <?php
                                wp_list_pages( array(
                                    'child_of'    => $find_children_of,
                                    'title_li'    => null,
                                    'sort_column' => 'menu_order',
                                ) );
                            ?>
                        </ul>
                    </div>
                </aside>

                <!-- Columna de contenido cuando HAY sidebar: 9 de 12 columnas -->
                <div class="col-lg-9">

            <?php else : ?>

                <!-- Columna de contenido cuando NO hay sidebar: 12 de 12 columnas -->
                <div class="col-12">

            <?php endif; ?>

                    <div class="page-card p-4 p-lg-5">

                        <header class="entry-header mb-4">
                            <h1 class="mb-1"><?php the_title(); ?></h1>

                            <?php if ( $the_parent ) : ?>
                                <!--
                                    BREADCRUMB — Ruta de regreso a la página padre
                                    Clases Bootstrap: d-flex, align-items-center, gap-2
                                    El &larr; es una entidad HTML para la flecha izquierda ←
                                -->
                                <nav class="mt-2" aria-label="Navegación de sección">
                                    <a href="<?php echo esc_url( get_permalink( $the_parent ) ); ?>"
                                       class="text-muted small text-decoration-none">
                                        &larr; Volver a <?php echo esc_html( get_the_title( $the_parent ) ); ?>
                                    </a>
                                    <span class="text-muted small"> / </span>
                                    <span class="small fw-semibold"><?php the_title(); ?></span>
                                </nav>
                            <?php endif; ?>
                        </header>

                        <!-- Contenido completo de la página generado por WordPress -->
                        <div class="generic-content">
                            <?php the_content(); ?>
                        </div>

                    </div>

                </div><!-- /col -->

        </div><!-- /row -->

    <?php endwhile; ?>

</main>

<?php
get_footer();
?>