<?php
// Carga del archivo de configuración global desde la raíz (sube 3 niveles)
require_once dirname(__DIR__, 3) . '/config/rhy_config.php';
?>
<!doctype html>
<html lang="es" data-bs-theme="light">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo RHY_CLIENT_NAME; ?> | Cálculo de Bebidas y Control de Stock</title>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS v5.3.8 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Hoja de Estilos Específica de Tablas -->
    <link rel="stylesheet" href="styletablas.css" />

    <!-- ESTILOS DINÁMICOS RHY -->
    <style>
        :root {
            --rhy-purple: <?php echo COLOR_PRIMARY; ?>;
            --rhy-purple-dark: <?php echo COLOR_PRIMARY_HOVER; ?>;
            --rhy-pink: <?php echo COLOR_SECONDARY; ?>;
            --rhy-gold: <?php echo COLOR_ACCENT; ?>;
            --rhy-text-dark: <?php echo COLOR_TEXT_MAIN; ?>;
            --rhy-bg-light: <?php echo COLOR_BG_MAIN; ?>;

            --font-elegant: <?php echo RHY_FONT_FAMILY_ELEGANT; ?>;
            --font-ui: <?php echo RHY_FONT_FAMILY_UI; ?>;
        }

        body {
            font-family: var(--font-ui) !important;
            background-color: var(--rhy-bg-light) !important;
        }

        .text-purple-brand {
            color: var(--rhy-purple) !important;
            font-family: var(--font-elegant) !important;
        }

        /* Botón Contorno Dinámico Corporativo con Hover Interactivo */
        .btn-outline-brand {
            border: 2px solid var(--rhy-purple) !important;
            color: var(--rhy-purple) !important;
            background-color: transparent !important;
            transition: all 0.25s ease-in-out !important;
        }

        .btn-outline-brand:hover {
            background-color: var(--rhy-purple) !important;
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
        }

        /* Bloquea cambio visual al interactuar */
        .tech-badge.no-hover,
        .tech-badge.no-hover:hover,
        .tech-badge.no-hover:focus,
        .tech-badge.no-hover:active {
            transform: none !important;
            box-shadow: 0 .125rem .25rem rgba(0, 0, 0, 0.075) !important; /* Mantiene la sombra estática original de Bootstrap */
            background-color: initial !important;
            border-color: transparent !important;
            outline: none !important;
        }


    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3 bg-light">

    <div class="container my-auto">
        <div class="row justify-content-center">
            <div class="col-xl-11">

                <!-- Contenedor Modal Ampliado y Moderno -->
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
                    
                    <!-- CABECERA -->
                    <div class="card-header bg-white px-4 py-4 border-bottom d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="fw-bold fs-2 text-purple-brand mb-0">
                                Cálculo de Bebidas y Control de Stock
                            </h3>
                        </div>
                        <a href="indextablas.php" class="btn-close" aria-label="Close"></a>
                    </div>

                    <!-- CUERPO -->
                    <div class="card-body p-4 p-lg-5">
                        <div class="row g-5 align-items-center">
                            
                            <!-- 1ª COLUMNA: Imagen de Previsualización y Botón Demo -->
                            <div class="col-lg-7">
                                <div class="card border border-light-subtle shadow-sm rounded-4 overflow-hidden h-100 preview-img-container">
                                    <div class="p-4 text-center">
                                        <img src="img/fcalcularexistencias.jpg" class="img-fluid rounded-3 shadow-sm w-100" alt="Cálculo de Bebidas" style="max-height: 320px; object-fit: contain;" onerror="this.src='img/fplanificasemana.png';" />
                                    </div>
                                    <div class="p-3 text-center border-top bg-light">
                                        <!-- BOTÓN PARA ABRIR TABLA2 EN NUEVA VENTANA -->
                                        <a href="tabla2.html" target="_blank" class="btn btn-outline-brand rounded-pill px-4 fw-semibold shadow-sm d-inline-flex align-items-center gap-2">
                                            <i class="bi bi-box-arrow-up-right"></i> Ver Demo interactiva
                                        </a>
                                    </div>
                                </div>
                            </div><!-- FIN 1ª COLUMNA -->

                            <!-- 2ª COLUMNA: Descripción General, Ventajas y Tecnologías -->
                            <div class="col-lg-5">
                                <div class="ps-lg-2">
                                    <!-- Descripción General -->
                                    <h2 class="card-title mb-3" style="color: var(--rhy-text-dark) !important;">Descripción General</h2>
                                    <h5 class="card-text text-muted mb-4">Calculadora interactiva para el control de inventario de bebidas en eventos, hostelería o gestión personal. Determina tragos restantes, ventas y alertas de reposición.</h5>
                                                                                
                                    <ul class="list-unstyled text-secondary vstack gap-2.5 mb-4">
                                        <li class="d-flex align-items-center"><i class="bi bi-check-circle-fill text-success me-2 fs-5"></i><span><strong>Cálculo automatizado</strong> de tragos vendidos y previsión de stock.</span></li>
                                        <li class="d-flex align-items-center"><i class="bi bi-check-circle-fill text-success me-2 fs-5"></i><span><strong>Impresión limpia</strong> con ocultación automática de controles.</span></li>
                                    </ul>

                                    <hr class="text-muted opacity-25 my-4">

                                    <!-- Tecnologías Utilizadas -->
                                    <h5 class="fw-bold text-dark fs-6 mb-3 text-uppercase tracking-wider">Tecnologías y Repositorio</h5>
                                    
                                    <div class="d-flex flex-wrap gap-2">
                                        <!-- HTML5 -->                                         
                                        <div class="tech-badge no-hover d-flex align-items-center gap-2 px-3 py-2 rounded-pill shadow-sm">
                                            <img src="img/IconoHTML.png" alt="HTML" style="height: 24px; width: auto;">
                                            <span class="fw-semibold small text-dark">HTML5</span>
                                        </div>

                                        <!-- CSS3 -->
                                        <div class="tech-badge no-hover d-flex align-items-center gap-2 px-3 py-2 rounded-pill shadow-sm">
                                            <img src="img/IconoCSS.png" alt="CSS" style="height: 24px; width: auto;">
                                            <span class="fw-semibold small text-dark">CSS3</span>
                                        </div>

                                        <!-- JavaScript -->
                                        <div class="tech-badge no-hover d-flex align-items-center gap-2 px-3 py-2 rounded-pill shadow-sm">
                                            <img src="img/IconoJS.png" alt="JavaScript" style="height: 24px; width: auto;">
                                            <span class="fw-semibold small text-dark">JavaScript</span>
                                        </div>

                                        <!-- GitHub -->
                                        <a href="https://github.com" target="_blank" class="tech-badge text-decoration-none d-flex align-items-center gap-2 px-3 py-2 rounded-pill shadow-sm text-dark">
                                            <img src="img/Iconogithub.png" alt="Github" style="height: 24px; width: auto;">
                                            <span class="fw-semibold small">GitHub</span>
                                        </a>
                                    </div>

                                </div>
                            </div><!-- FIN 2ª COLUMNA -->

                        </div>
                    </div>

                    <!-- PIE DE PÁGINA / ACCESOS (Botones Volver y Descargar) -->
                    <div class="card-footer bg-light px-4 py-3 border-top d-flex justify-content-end gap-2">
                        <a href="indextablas.php" class="btn btn-outline-secondary px-4 rounded-pill">
                            Volver
                        </a>

                        <!-- BOTÓN DESCARGAR VINCULADO A DESCARGAR.PHP PARA LA PÁGINA 2 -->
                        <a href="descargar.php?archivo=pagina2" class="btn px-4 shadow-sm rounded-pill text-white btn-cta-primary d-inline-flex align-items-center">
                            <i class="bi bi-download me-2"></i>Descargar
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>