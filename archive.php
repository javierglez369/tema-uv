<?php

get_header();

/*
 * ARCHIVE.PHP — Archivo de entradas filtradas
 * =============================================
 * WordPress usa esta plantilla para mostrar:
 * - Archivo por categoría (/category/nombre/)
 * - Archivo por etiqueta (/tag/nombre/)
 * - Archivo por fecha (/2024/01/)
 * - Archivo por autor (/author/nombre/)
 *
 * the_archive_title() y the_archive_description() muestran
 * automáticamente el título y descripción del archivo activo.
 *
 * El layout de posts es idéntico al de index.php (cards Bootstrap),
 * solo se agrega el encabezado del archivo como sección diferenciada.
 */
?>

<main class="container py-5">

    <!--
        ENCABEZADO DEL ARCHIVO
        =======================
        Clases Bootstrap: mb-5 (margen inferior), pb-3 (padding inferior)
        Clase del tema: archive-header (borde inferior gris desde style.css)

        the_archive_title(): genera automáticamente el título del archivo,
        por ejemplo: "Categoría: Noticias" o "Etiqueta: Bootstrap".

        the_archive_description(): muestra la descripción si está configurada
        en el admin de WordPress (Entradas > Categorías > Descripción).
    -->
    <header class="archive-header">
        <h1 class="page-title display-6 fw-bold"><?php the_archive_title(); ?></h1>
        <div class="archive-intro lead text-muted">
            <?php the_archive_description(); ?>
        </div>
    </header>

    <?php while ( have_posts() ) : the_post(); ?>

        <!--
            TARJETA DE POST — idéntica a index.php
            El mismo diseño garantiza consistencia visual
            entre el listado del blog y los archivos.
        -->
        <article class="post-item card mb-4">
            <div class="card-body">

                <h2 class="card-title h4">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>

                <div class="metabox">
                    Publicado por <?php the_author_posts_link(); ?>
                    el <?php the_time('d.m.Y'); ?>
                    en <?php echo get_the_category_list(', '); ?>
                </div>

                <div class="generic-content mt-3">
                    <?php the_excerpt(); ?>
                </div>

                <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm mt-2">
                    Seguir leyendo &rarr;
                </a>

            </div>
        </article>

    <?php endwhile; ?>

    <div class="pagination-wrapper">
        <?php echo paginate_links(); ?>
    </div>

</main>

<?php
get_footer();
?>