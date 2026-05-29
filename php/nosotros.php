<?php
require_once __DIR__ . '/db_connect.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros - NCS Dotaciones Industriales</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../assets/navbar.php'; ?>
    <main class="page page-about premium-about">
        <section class="about-hero">
            <div class="about-hero-copy">
                <small class="eyebrow">Nosotros</small>
                <h1>NCS: excelencia en dotaciones empresariales</h1>
                <p class="intro-text">Somos una empresa Caleña dedicada a la confección de dotaciones corporativas de acuerdo con las necesidades de cada industria.</p>          
                <p>
                Desde 2019 hemos estado al servicio de empresas privadas y del sector público, caracterizándonos por la calidad de nuestros productos, atendiendo requerimientos de seguridad industrial, dotación administrativa, operativa y línea ejecutiva, prestamos servicio de bordado y estampado.</p>
                <br>
                <div class="hero-cta">
                    <a href="contacto.php" class="btn-primary btn-large">Solicita una consultoría</a>
                    <a href="tienda.php" class="btn-secondary btn-large">Ver nuestras líneas</a>
                </div>
            </div>
            <div class="about-hero-visual"></div>
        </section>

        <section class="about-story">
            <div class="section-headline">
                <span class="section-label">Historia</span>
                <h2>Una trayectoria forjada en tejido, técnica y confianza</h2>
            </div>
            <div class="history-grid">
                <div class="history-copy">
                    <p>Desde nuestros inicios, NCS ha trabajado con empresas industriales y corporativas para crear dotaciones que unen estética sólida y funcionalidad operativa. Cada proyecto parte de una planificación rigurosa, un diseño pensado y un control de calidad que garantiza resultados consistentes.</p>
                    <br>
                    <p>Cada proyecto nace de un proceso estratégico que inicia con una planeación rigurosa, continúa con un diseño cuidadosamente estructurado y se fortalece mediante estrictos controles de calidad en cada etapa de producción. Esto nos permite garantizar acabados de alto nivel, materiales confiables y resultados consistentes que no solo proyectan una imagen corporativa impecable, sino que también aportan confort, durabilidad y confianza en el desempeño diario de cada equipo de trabajo.</p>
                </div>
                <div class="history-visual">
                    <div class="history-card"><img src="../image/TEJIDO.png" alt="Historia de NCS"></div>
                </div>
            </div>
        </section>

        <section class="mission-vision">
    <article class="mission-card">
        <span class="card-label">Misión</span>
        <p>
            Somos un equipo de alto desempeño dedicado a llevar a DOTACIONES NCS a ser una marca líder a nivel nacional con participación internacional, basado en ser la marca con mejor valor percibido en Colombia, acorde con las últimas tendencias de la moda enfocado en DOTACIONES que satisfaga las necesidades de nuestros clientes generando una experiencia memorable. Buscando la innovación permanente dentro de los estándares de calidad definidos para nuestros productos, la efectividad en nuestra cadena de valor, el bienestar y desarrollo de nuestro talento humano, proveedores y accionistas para ser una empresa rentable y competitiva contribuyendo de esta forma al desarrollo económico y social de nuestro entorno.
        </p>
    </article>

    <article class="mission-card">
        <span class="card-label">Visión</span>
        <p>
            Ser una empresa colombiana con la experiencia en confección en prendas de vestir de dotación  siendo lideres de fabricación y comercialización a nivel regional, reconocidos por nuestra calidad e impulso a la industria nacional.</p>
        <br>
        <p>
            Nuestro enfoque será en la administración responsable de recursos, innovación de nuestros procesos y productos a través de la interpretación de tendencias de moda en uniformes brindado reconocimiento y comodidad a sus empleados.
        </p>
    </article>
</section>

        <section class="philosophy-section">
            <div class="section-label">Filosofía empresarial</div>
            <div class="philosophy-grid">
                <article class="philosophy-card">
                    <h4>Calidad</h4>
                    <p>Textiles seleccionados, acabados impecables y procesos de supervisión en cada etapa.</p>
                </article>
                <article class="philosophy-card">
                    <h4>Cumplimiento</h4>
                    <p>Plazos respetados, entregas coordinadas y comunicación directa con cada cliente.</p>
                </article>
                <article class="philosophy-card">
                    <h4>Innovación</h4>
                    <p>Actualización constante en tejidos, patrones y soluciones técnicas para dotaciones modernas.</p>
                </article>
                <article class="philosophy-card">
                    <h4>Precisión</h4>
                    <p>Mediciones exactas, personalización detallada y gestión profesional de cada lote.</p>
                </article>
            </div>
        </section>

        <section class="production-process">
            <div class="section-headline">
                <span class="section-label">Proceso productivo</span>
                <h2>De la idea a la prenda corporativa con pasos claros y controlados</h2>
            </div>
            <div class="timeline-grid">
                <article class="timeline-step">
                    <span>1</span>
                    <h4>Diagnóstico</h4>
                    <p>Análisis de necesidades empresariales, ambiente laboral y objetivos de marca.</p>
                </article>
                <article class="timeline-step">
                    <span>2</span>
                    <h4>Diseño</h4>
                    <p>Desarrollo de muestras, selección de tejidos y propuesta visual alineada a la identidad.</p>
                </article>
                <article class="timeline-step">
                    <span>3</span>
                    <h4>Producción</h4>
                    <p>Fabricación con estándares industriales, control de calidad y ajuste de tallas.</p>
                </article>
                <article class="timeline-step">
                    <span>4</span>
                    <h4>Entrega</h4>
                    <p>Logística coordinada, embalaje premium y seguimiento post-entrega.</p>
                </article>
            </div>
        </section>

          <section class="value-section">
            <div class="section-label">Difernciales Competitivos</div>
            <div class="value-grid">
                <article class="value-card">
                    <span class="value-badge"><img src="../image/PERSONALIZACION.png" alt="Persona - Calidad" /></span>
                    <h3>Diseño exclusivo</h3>
                    <p>Configuraciones únicas para cada industria y normativa corporativa.</p>
                </article>
                <article class="value-card">
                    <span class="value-badge"><img src="../image/CALIDAD2.png" alt="Persona - Diseño" /></span>
                    <h3>Control de calidad</h3>
                    <p>Revisión exhaustiva de materiales, costuras y presentación final.</p>
                </article>
                <article class="value-card">
                    <span class="value-badge"><img src="../image/2.png" alt="Persona - Producción" /></span>
                    <h3>Respuesta eficiente</h3>
                    <p>Capacidad de reacción rápida para demandas empresariales y renovaciones de temporada.</p>
                </article>
                <article class="value-card">
                    <span class="value-badge"><img src="../image/ENTREGA2.png" alt="Persona - Cumplimiento" /></span>
                    <h3>Personalización</h3>
                    <p>Aplicaciones de branding, numeración y ajustes específicos de cada equipo.</p>
                </article>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../assets/footer.php'; ?>
</body>
</html>
