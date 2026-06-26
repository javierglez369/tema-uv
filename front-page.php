<?php
get_header();
?>

<!--
    SECCIÓN HERO — Portada principal (front-page.php)
    ===================================================
    Esta sección solo se muestra en la página de inicio.
    WordPress usa front-page.php cuando se configura una
    "Página de inicio estática" en Ajustes > Lectura.

    Clases propias del tema (definidas en style.css):
    - home-hero: aplica el fondo degradado azul UV, padding
      generoso y centrado del texto.

    Clases Bootstrap utilizadas dentro:
    - container: limita y centra el ancho máximo del contenido.
    - display-4: tamaño de fuente grande tipo "headline" de Bootstrap.
    - fw-bold: font-weight: 700 (negrita).
    - lead: párrafo con tamaño y weight ligeramente aumentados.
    - btn-hero: clase del tema (style.css) para el botón pill dorado.
-->
<section class="home-hero">
    <div class="container">
        <h1 class="display-4 fw-bold">Bienvenid@ a mi Sitio UV</h1>
        <p class="lead">Diseño de soluciones profesionales</p>
        <a href="<?php echo esc_url( site_url('/blog') ); ?>" class="btn-hero">
            Visita nuestro blog
        </a>
    </div>
</section>

<?php
get_footer();
?>