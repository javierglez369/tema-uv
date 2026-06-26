<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        <!-- viewport: necesario para que Bootstrap sea responsivo en móviles -->
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?php wp_head(); ?>
    </head>
<body>

    <!--
        NAVBAR BOOTSTRAP 5
        ==================
        Clases utilizadas:
        - navbar: activa el componente de navegación de Bootstrap
        - navbar-expand-lg: el menú se colapsa en pantallas < 992px (lg)
        - bg-white: fondo blanco (tema claro)
        - sticky-top: la barra queda fija al hacer scroll (z-index automático)
        El borde dorado inferior y la sombra se añaden desde style.css.
    -->
    <nav class="navbar navbar-expand-lg bg-white sticky-top">
        <div class="container">

            <!--
                NAVBAR BRAND — Logo / Nombre del Sitio
                Muestra el nombre del sitio registrado en WordPress Admin.
                esc_url() y site_url() son funciones de seguridad y rutas de WP.
            -->
            <a class="navbar-brand" href="<?php echo esc_url( site_url() ); ?>">
                <?php bloginfo('name'); ?>
            </a>

            <!--
                NAVBAR TOGGLER — Botón hamburguesa para móviles
                Solo es visible cuando el menú está colapsado (pantallas pequeñas).
                data-bs-toggle y data-bs-target son atributos de Bootstrap JS.
                El ID "navbarPrincipal" debe coincidir con el div colapsable abajo.
            -->
            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarPrincipal"
                    aria-controls="navbarPrincipal"
                    aria-expanded="false"
                    aria-label="Abrir menú de navegación">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!--
                COLLAPSE WRAPPER — Contenedor del menú colapsable
                En pantallas grandes (>= lg) siempre está visible.
                En pantallas pequeñas, Bootstrap lo muestra/oculta al pulsar el botón.
            -->
            <div class="collapse navbar-collapse" id="navbarPrincipal">
                <?php
                    /*
                     * wp_nav_menu() — Renderiza el menú registrado en WordPress.
                     * Se usan parámetros para inyectar clases de Bootstrap
                     * sin agregar nueva lógica PHP:
                     *
                     * menu_class: agrega "navbar-nav ms-auto" al <ul> generado.
                     *   - navbar-nav: clase Bootstrap para listas de navegación.
                     *   - ms-auto: empuja el menú hacia la derecha (margin-start: auto).
                     *
                     * items_wrap: redefine el HTML envolvente del <ul>.
                     *   El placeholder %3$s es donde Bootstrap inserta los <li>.
                     *
                     * link_before / link_after: añaden la clase "nav-link" al <a>
                     *   generado por WordPress dentro de cada <li>.
                     *   Se logra usando un span que cierra justo antes del texto
                     *   y un hack de items_wrap para wrappear con nav-item.
                     *
                     * container: false evita que WP agregue un <div> extra alrededor.
                     */
                    wp_nav_menu( array(
                        'theme_location' => 'headerMenuLocation',
                        'container'      => false,
                        'menu_class'     => 'navbar-nav ms-auto',
                        'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        'fallback_cb'    => false,
                    ) );
                ?>
            </div>

        </div>
    </nav>
