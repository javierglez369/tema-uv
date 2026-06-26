
    <!--
        FOOTER — Pie de página institucional
        =====================================
        Clases Bootstrap utilizadas:
        - site-footer: clase del tema para aplicar el fondo azul UV desde style.css
        - container: centra y limita el ancho del contenido
        - row / col-md-6: layout de dos columnas en pantallas medianas y grandes
        - text-center / text-md-start / text-md-end: alineación responsiva del texto
        - mt-auto: empuja el footer al fondo si el body usa flexbox (min-height: 100vh)
    -->
    <footer class="site-footer">
        <div class="container">
            <div class="row align-items-center">

                <!-- Columna izquierda: nombre del sitio -->
                <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                    <strong><?php bloginfo('name'); ?></strong>
                </div>

                <!-- Columna derecha: copyright con año dinámico -->
                <div class="col-md-6 text-center text-md-end">
                    <!-- date('Y') imprime el año actual automáticamente -->
                    &copy; <?php echo esc_html( date('Y') ); ?> — Todos los derechos reservados
                </div>

            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>