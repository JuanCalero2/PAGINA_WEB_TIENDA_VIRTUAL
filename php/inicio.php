<?php
require_once __DIR__ . '/db_connect.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - NCS Dotaciones Industriales</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../assets/navbar.php'; ?>
    <main class="page page-home premium-home">
        <section class="hero-section">
    <div class="hero-copy">
        <span class="eyebrow">NCS DOTACIONES INDUSTRIALES</span>

        <h1>Dotaciones que proyectan liderazgo</h1>

        <p class="hero-text">
            Vestimos equipos ejecutivos e industriales con piezas premium 
            que reflejan disciplina corporativa, desempeño seguro y presencia de alto nivel.
        </p>

        <div class="hero-actions">
            <a href="tienda.php" class="btn-primary btn-large">Cotiza tu dotación</a>
            <a href="contacto.php" class="btn-secondary btn-large">Solicitar asesoría</a>
        </div>

        <div class="hero-details">
            <div>
                <span>Branding serio</span>
                <strong>Diseño industrial exclusivo</strong>
            </div>
            <div>
                <span>Entrega confiable</span>
                <strong>Logística puntual y profesional</strong>
            </div>
        </div>
    </div>

    <div class="hero-media">
        <img src="../image/DOTACIONES.png" alt="Logo NCS" class="hero-logo">
    </div>
</section>

        <section class="value-section">
            <div class="section-label">Propuesta de valor</div>
            <div class="value-grid">
                <article class="value-card">
                    <span class="value-badge"><img src="../image/CALIDAD.png" alt="Persona - Calidad" /></span>
                    <h3>Calidad textil superior</h3>
                    <p>Materiales técnicos y acabados premium que aseguran durabilidad y confort en cada jornada.</p>
                </article>
                <article class="value-card">
                    <span class="value-badge"><img src="../image/CORPORATIVO.png" alt="Persona - Diseño" /></span>
                    <h3>Diseño corporativo</h3>
                    <p>Uniformes desarrollados para transmitir autoridad, cohesión y modernidad en espacios ejecutivos.</p>
                </article>
                <article class="value-card">
                    <span class="value-badge"><img src="../image/PERSONALIZADO.png" alt="Persona - Producción" /></span>
                    <h3>Producción personalizada</h3>
                    <p>Soluciones a medida con tallas, colores y elementos de marca para cada equipo de trabajo.</p>
                </article>
                <article class="value-card">
                    <span class="value-badge"><img src="../image/SATISFACCION.png" alt="Persona - Cumplimiento" /></span>
                    <h3>Cumplimiento empresarial</h3>
                    <p>Procesos certificados y seguimiento especializado desde la prueba hasta la entrega final.</p>
                </article>
            </div>
        </section>

        <section class="product-highlights">
            <?php
            // Obtener 5 productos destacados de forma aleatoria desde la base de datos
            $featured = [];
            if (isset($pdo) && $pdo) {
                try {
                    $stmt = $pdo->query('SELECT ID_PRODUCTO AS id, NOMBRE AS name, DESCRIPCION AS description, PRECIO AS price, STOCK AS stock, IMAGEN AS image, CATEGORIA AS category, TALLA AS size, GENERO AS gender FROM PRODUCTOS ORDER BY RAND() LIMIT 4');
                    $featured = $stmt->fetchAll();
                } catch (Exception $e) {
                    $featured = [];
                }
            }

            // Fallback estático si no hay productos en la BD
            if (empty($featured)) {
                $featured = [
                    ['id' => 0, 'name' => 'Chaqueta ejecutiva', 'description' => 'Acabado técnico con detalles metálicos y corte moderno.', 'price' => '98.00', 'image' => '../image/placeholder.svg', 'category' => 'Chaqueta', 'size' => 'S,M,L,XL', 'gender' => 'Mujer'],
                    ['id' => 1, 'name' => 'Pantalón táctico', 'description' => 'Resistente, elegante y compatible con ambientes industriales.', 'price' => '72.00', 'image' => '../image/placeholder.svg', 'category' => 'Pantalón', 'size' => 'M,L,XL', 'gender' => 'Hombre'],
                    ['id' => 2, 'name' => 'Chaleco corporativo', 'description' => 'Textiles premium con branding discreto para equipos profesionales.', 'price' => '54.00', 'image' => '../image/placeholder.svg', 'category' => 'Chaleco', 'size' => 'S,M,L', 'gender' => 'Unisex'],
                    ['id' => 3, 'name' => 'Calzado reforzado', 'description' => 'Protección ergonómica con diseño sobrio para ejecutivos y técnicos.', 'price' => '120.00', 'image' => '../image/placeholder.svg', 'category' => 'Calzado', 'size' => '40,41,42,43', 'gender' => 'Unisex'],
                    ['id' => 4, 'name' => 'Polera técnica', 'description' => 'Ligera y transpirable para jornadas activas en ambientes corporativos.', 'price' => '36.00', 'image' => '../image/placeholder.svg', 'category' => 'Polera', 'size' => 'S,M,L,XL', 'gender' => 'Unisex'],
                ];
            }
            ?>
            <div class="section-label">Productos destacados</div>
            <div style="display:none;"><strong id="product-count">Mostrando <?php echo count($featured); ?> productos</strong></div>
            <div class="product-grid">
                <?php foreach ($featured as $p): ?>
                    <?php
                        $img = !empty($p['image']) ? $p['image'] : '../image/placeholder.svg';
                        $price = isset($p['price']) ? number_format((float)$p['price'], 2, ',', '.') : '0,00';
                        $priceValue = isset($p['price']) ? (float)$p['price'] : 0;
                        $pid = (int)($p['id'] ?? 0);
                        $desc = $p['description'] ?? '';
                    ?>
                    <?php $sizeAttr = !empty($p['size']) ? $p['size'] : 'S,M,L'; ?>
                    <?php $category = !empty($p['category']) ? $p['category'] : 'Dotación'; ?>
                    <?php $gender = !empty($p['gender']) ? $p['gender'] : 'Unisex'; ?>
                    <article class="product-card" data-id="<?php echo htmlspecialchars($pid); ?>" data-price="<?php echo htmlspecialchars($priceValue); ?>" data-image="<?php echo htmlspecialchars($img); ?>" data-name="<?php echo htmlspecialchars($p['name']); ?>" data-description="<?php echo htmlspecialchars($desc); ?>" data-size="<?php echo htmlspecialchars($sizeAttr); ?>" data-category="<?php echo htmlspecialchars($category); ?>" data-gender="<?php echo htmlspecialchars($gender); ?>">
                        <div class="product-card-image" role="button" tabindex="0" aria-label="Ver información de <?php echo htmlspecialchars($p['name']); ?>">
                            <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                        </div>
                        <div class="product-card-body">
                            <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                        </div>
                        <div class="product-card-footer">
                            <div>
                                <strong>$<?php echo htmlspecialchars($price); ?></strong>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="partners-section">
            <div class="section-label">Empresas que confían</div>
            <div class="partner-grid">
                <div class="partner-logo"><img src="../image/PALLOMARO.jpg" alt="PALLOMARO"></div>
                <div class="partner-logo"><img src="../image/CREMIL.png" alt="CREMIL"></div>
                <div class="partner-logo"><img src="../image/PRONAVICOLA.jpg" alt="PRONAVICOLA"></div>
                <div class="partner-logo"><img src="../image/ENRIKO.png" alt="ENRIKO"></div>
                <div class="partner-logo"><img src="../image/CENTROVALLE.jpg" alt="ENRIKO"></div>
            </div>
        </section>

        <section class="testimonials-section">
            <div class="section-label">Testimonios empresariales</div>
            <div class="testimonial-grid">
                <article class="testimonial-card">
                    <p>“NCS elevó nuestra presencia en planta con dotaciones elegantes y resistentes. El proceso fue profesional y transparente.”</p>
                    <strong>Laura Gómez, Gerente de Operaciones</strong>
                </article>
                <article class="testimonial-card">
                    <p>“La calidad del vestuario supera nuestras expectativas y refuerza la confianza de clientes y colaboradores.”</p>
                    <strong>Fernando Ruiz, Director Comercial</strong>
                </article>
            </div>
        </section>

        <section class="final-cta">
            <div>
                <span class="eyebrow">Listo para transformar tu imagen</span>
                <h2>Eleva la imagen de tu empresa</h2>
            </div>
            <a href="contacto.php" class="btn-primary btn-large">Habla con nuestro equipo</a>
        </section>
    </main>

    <?php include __DIR__ . '/../assets/footer.php'; ?>
    <script src="../js/global.js"></script>
    <script src="../js/store.js"></script>
</body>
</html>
