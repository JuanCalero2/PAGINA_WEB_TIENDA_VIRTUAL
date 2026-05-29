<?php
header('Location: tienda.php');
exit;
    try {
        $stmt = $pdo->query('SELECT ID_PRODUCTO AS id, NOMBRE AS name, DESCRIPCION AS description, PRECIO AS price, STOCK AS stock, IMAGEN AS image FROM PRODUCTOS ORDER BY FECHA_CREACION DESC LIMIT 12');
        $products = $stmt->fetchAll();
    } catch (Exception $e) {
        $products = [];
    }

function getProductSizes(array $product): array
{
    if (!empty($product['size'])) {
        return array_map('trim', explode(',', $product['size']));
    }
    if (!empty($product['talla'])) {
        return array_map('trim', explode(',', $product['talla']));
    }
    $id = (int)($product['id'] ?? 0);
    $presets = [
        ['S', 'M', 'L'],
        ['M', 'L', 'XL'],
        ['XS', 'S', 'M'],
        ['L', 'XL'],
        ['S', 'M'],
    ];
    return $presets[$id % count($presets)];
}
if (empty($products)) {
    $products = [
        [
            'id' => 0,
            'name' => 'Camisa corporativa',
            'price' => '54.99',
            'category' => 'Camisa',
            'label' => 'Clásico',
            'description' => 'Camisas empresariales para dotaciones con acabado fino y tejido transpirable.',
            'image' => '../image/placeholder.svg',
            'size' => 'S,M,L,XL'
        ],
        [
            'id' => 1,
            'name' => 'Pantalón industrial',
            'price' => '72.00',
            'category' => 'Pantalón',
            'label' => 'Resistente',
            'description' => 'Pantalones de trabajo diseñados para comodidad y durabilidad.',
            'image' => '../image/placeholder.svg',
            'size' => 'M,L,XL'
        ],
        [
            'id' => 2,
            'name' => 'Chaqueta ejecutiva',
            'price' => '98.00',
            'category' => 'Chaqueta',
            'label' => 'Ejecutiva',
            'description' => 'Chaquetas elegantes para dotaciones corporativas y eventos empresariales.',
            'image' => '../image/placeholder.svg',
            'size' => 'S,M,L,XL'
        ],
        [
            'id' => 3,
            'name' => 'Polera técnica',
            'price' => '32.50',
            'category' => 'Polera',
            'label' => 'Básico',
            'description' => 'Poleras corporativas cómodas para entornos activos y eventos empresariales.',
            'image' => '../image/placeholder.svg',
            'size' => 'XS,S,M,L'
        ],
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dotaciones Corporativas</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/store.css">
</head>
<body>
    <?php include __DIR__ . '/../assets/navbar.php'; ?>
    <main class="page page-store company-store">
        <section class="intro-section">
            <div class="intro-copy">
                <span class="hero-eyebrow">Dotaciones empresariales</span>
                <h1>Ropa corporativa para equipos que representan</h1>
                <p>Confeccionamos dotaciones empresariales con calidad, estilo y funcionalidad, con soluciones de compra y atención personalizada.</p>
                <div class="hero-actions">
                    <a href="#productos" class="btn-primary">Ver tienda</a>
                    <a href="#nosotros" class="btn-secondary">Conócenos</a>
                </div>
            </div>
            <div class="intro-summary">
                <div class="company-card">
                    <h3>¿Qué ofrecemos?</h3>
                    <p>Dotaciones completas para empresas con prendas corporativas pensadas para proyectar una imagen profesional y bien alineada a tu marca.</p>
                </div>
            </div>
        </section>

        <section class="section-about" id="nosotros">
            <div class="about-grid">
                <article class="company-card">
                    <h2>Un aliado en dotaciones empresariales</h2>
                    <p>Proveemos uniformes, prendas de trabajo y accesorios con atención personalizada para procesos de compras corporativas.</p>
                </article>
                <article class="company-card">
                    <h3>Nuestra experiencia</h3>
                    <p>Más de 10 años apoyando a equipos y empresas con soluciones de dotación seguras, funcionales y profesionales.</p>
                </article>
            </div>
        </section>

        <section class="section-values">
            <div class="value-card">
                <span>Visión</span>
                <p>Ser la marca líder en dotaciones empresariales, reconocida por calidad, servicio y coherencia corporativa.</p>
            </div>
            <div class="value-card">
                <span>Misión</span>
                <p>Entregar vestuario corporativo y dotaciones empresariales con materiales duraderos, diseño cuidado y procesos accesibles.</p>
            </div>
        </section>

        <section class="section-products" id="productos">
            <div class="section-header">
                <div>
                    <small>Tienda</small>
                    <h2>Productos para tu dotación</h2>
                </div>
                <div class="product-filters">
                    <button type="button" class="filter-btn active" data-filter="all">Todas</button>
                    <button type="button" class="filter-btn" data-filter="XS">XS</button>
                    <button type="button" class="filter-btn" data-filter="S">S</button>
                    <button type="button" class="filter-btn" data-filter="M">M</button>
                    <button type="button" class="filter-btn" data-filter="L">L</button>
                    <button type="button" class="filter-btn" data-filter="XL">XL</button>
                </div>
            </div>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <?php
                        $category = $product['category'] ?? 'Dotación';
                        $label = $product['label'] ?? 'Nuevo';
                        $image = !empty($product['image']) ? $product['image'] : '../image/placeholder.svg';
                        $description = $product['description'] ?: 'Prenda diseñada para dotaciones empresariales.';
                        $price = number_format((float)($product['price'] ?? 0), 2, ',', '.');
                        $sizes = getProductSizes($product);
                        $sizeList = implode(', ', $sizes);
                        $sizeAttr = implode(',', $sizes);
                        $productId = (int)($product['id'] ?? 0);
                    ?>
                    <article class="product-card" data-size="<?php echo htmlspecialchars($sizeAttr); ?>">
                        <div class="product-card-image">
                            <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <span class="product-tag"><?php echo htmlspecialchars($label); ?></span>
                        </div>
                        <div class="product-card-body">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        </div>
                        <div class="product-card-footer">
                            <div>
                                <strong>$<?php echo htmlspecialchars($price); ?></strong>
                            </div>
                            <?php if ($productId > 0): ?>
                                <form class="cart-form" action="cart_action.php" method="post">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($productId); ?>">
                                    <button class="btn-primary btn-small" type="submit">Agregar</button>
                                </form>
                            <?php else: ?>
                                <button class="btn-primary btn-small" type="button" disabled>Sin stock</button>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section-contact" id="contacto">
            <div class="section-header">
                <div>
                    <small>Contacto</small>
                    <h2>Hablemos de tu próxima dotación</h2>
                </div>
            </div>
            <div class="contact-layout">
                <div class="contact-form-card">
                    <?php if ($contactSuccess): ?>
                        <div class="alert alert-secondary"><?php echo htmlspecialchars($contactSuccess); ?></div>
                    <?php endif; ?>
                    <?php if ($contactError): ?>
                        <div class="alert alert-error"><?php echo htmlspecialchars($contactError); ?></div>
                    <?php endif; ?>
                    <form action="contact_action.php" method="post" class="contact-form">
                        <label>
                            Nombre completo
                            <input type="text" name="name" required>
                        </label>
                        <label>
                            Correo electrónico
                            <input type="email" name="email" required>
                        </label>
                        <label>
                            Teléfono
                            <input type="tel" name="phone">
                        </label>
                        <label>
                            Mensaje
                            <textarea name="message" rows="6" required></textarea>
                        </label>
                        <button type="submit" class="btn-primary">Enviar mensaje</button>
                    </form>
                </div>
                <aside class="contact-aside">
                    <div class="login-panel">
                        <h3>Iniciar sesión</h3>
                        <p>Si ya eres cliente, accede al panel para gestionar pedidos y productos.</p>
                        <a href="login.php" class="btn-secondary">Ingresar</a>
                    </div>
                    <div class="contact-card">
                        <h4>Información</h4>
                        <p>Tel: +57 300 000 0000</p>
                        <p>Email: info@dotaciones.com</p>
                        <p>Soporte para dotaciones empresariales y pedidos a medida.</p>
                    </div>
                </aside>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/../assets/footer.php'; ?>
    <script src="../js/global.js"></script>
    <script src="../js/store.js"></script>
</body>
</html>
