<?php

get_header();

/*
 * INDEX.PHP — Listado principal del blog
 * ========================================
 * Esta plantilla muestra todas las entradas del blog en orden cronológico.
 * WordPress la usa cuando no existe una plantilla más específica (archive.php
 * para archivos de categorías, etiquetas, fechas, etc.).
 *
 * Estructura Bootstrap utilizada:
 * - main.container.py-5: área de contenido centrada con padding vertical
 * - article.card: cada entrada se presenta como una tarjeta Bootstrap
 * - card-body: padding interior de la tarjeta
 * - h2.card-title: título del post con clase de tarjeta Bootstrap
 * - btn.btn-outline-primary.btn-sm: botón de "Seguir leyendo" pequeño y discreto
 */
?>

<main class="container py-5">

    <?php while ( have_posts() ) : the_post(); ?>

        <!--
            TARJETA DE POST
            ================
            Clases Bootstrap: card, mb-4 (margen inferior entre cards)
            Clase del tema: post-item (añade borde izquierdo azul UV y hover effect)
        -->
        <article class="post-item card mb-4">
            <div class="card-body">

                <!-- Título del post enlazado a su entrada individual -->
                <h2 class="card-title h4">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>

                <!--
                    METABOX — Información del autor, fecha y categoría
                    Clase del tema: metabox (texto pequeño y gris con borde superior)
                -->
                <div class="metabox">
                    Publicado por <?php the_author_posts_link(); ?>
                    el <?php the_time('d.m.Y'); ?>
                    en <?php echo get_the_category_list(', '); ?>
                </div>

                <!-- Extracto automático generado por WordPress -->
                <div class="generic-content mt-3">
                    <?php the_excerpt(); ?>
                </div>

                <!--
                    BOTÓN "SEGUIR LEYENDO"
                    Clases Bootstrap: btn, btn-outline-primary (borde azul UV), btn-sm (tamaño pequeño)
                -->
                <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm mt-2">
                    Seguir leyendo &rarr;
                </a>

            </div>
        </article>

    <?php endwhile; ?>

    <!--
        PAGINACIÓN
        ===========
        paginate_links() genera los links de navegación entre páginas del blog.
        Bootstrap no tiene un componente directo para este output de WordPress,
        por eso se envuelve en el div.pagination-wrapper cuyo CSS
        está definido en style.css para darle apariencia de paginación.
    -->
    <div class="pagination-wrapper">
        <?php echo paginate_links(); ?>
    </div>

</main>

<?php
get_footer();
?>