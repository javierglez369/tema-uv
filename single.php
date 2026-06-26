<?php

get_header();

/*
 * SINGLE.PHP — Vista individual de una entrada del blog
 * =======================================================
 * Esta plantilla se usa cuando el visitante abre una entrada
 * específica del blog (URL tipo: /mi-sitio/nombre-de-la-entrada/).
 *
 * Estructura Bootstrap utilizada:
 * - main.container.py-5: área principal centrada con padding vertical
 * - .single-post-card: clase del tema (style.css) — fondo blanco y sombra
 * - p-4 p-lg-5: padding interior responsivo (Bootstrap spacing utilities)
 * - .entry-header: sección del encabezado con borde inferior azul UV
 * - h1.mb-1: título del post con margen inferior pequeño
 * - .metabox: clase del tema para mostrar autor, fecha, categorías
 */
?>

<main class="container py-5">

    <?php while ( have_posts() ) : the_post(); ?>

        <article class="single-post-card p-4 p-lg-5">

            <!--
                ENCABEZADO DEL POST
                ====================
                .entry-header aplica desde style.css un borde inferior
                en color azul UV para separar visualmente el título del contenido.
            -->
            <header class="entry-header mb-4">
                <h1 class="mb-1"><?php the_title(); ?></h1>

                <!--
                    METABOX de entrada individual
                    Clase del tema: metabox
                    Muestra autor, fecha y categorías del post.
                -->
                <div class="metabox">
                    Publicado por <?php the_author_posts_link(); ?>
                    el <?php the_time('d.m.Y'); ?>
                    en <?php echo get_the_category_list(', '); ?>
                </div>
            </header>

            <!-- Contenido completo del post generado por WordPress -->
            <div class="generic-content">
                <?php the_content(); ?>
            </div>

        </article>

    <?php endwhile; ?>

</main>

<?php
get_footer();
?>