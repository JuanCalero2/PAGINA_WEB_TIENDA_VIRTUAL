<?php
require_once __DIR__ . '/db_connect.php';
$products = [];
$hasShowSizes = $pdo ? db_has_column($pdo, 'PRODUCTOS', 'MUESTRA_TALLAS') : false;
$hasExtraImages = $pdo ? db_has_column($pdo, 'PRODUCTOS', 'IMAGEN_2') : false;
if ($pdo) {
    try {
        $select = 'SELECT ID_PRODUCTO AS id, NOMBRE AS name, DESCRIPCION AS description, PRECIO AS price, STOCK AS stock, IMAGEN AS image, CATEGORIA AS category, TALLA AS size, GENERO AS gender';
        if ($hasShowSizes) {
            $select .= ', MUESTRA_TALLAS AS show_sizes';
        }
        if ($hasExtraImages) {
            $select .= ', IMAGEN_2 AS image_2';
        }
        $stmt = $pdo->query($select . ' FROM PRODUCTOS ORDER BY FECHA_CREACION DESC');
        $products = $stmt->fetchAll();
    } catch (Exception $e) {
        $products = [];
    }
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
            'size' => 'S,M,L,XL',
            'gender' => 'Unisex'
        ],
        [
            'id' => 1,
            'name' => 'Pantalón industrial',
            'price' => '72.00',
            'category' => 'Pantalón',
            'label' => 'Resistente',
            'description' => 'Pantalones de trabajo diseñados para comodidad y durabilidad.',
            'image' => '../image/placeholder.svg',
            'size' => 'M,L,XL',
            'gender' => 'Hombre'
        ],
        [
            'id' => 2,
            'name' => 'Chaqueta ejecutiva',
            'price' => '98.00',
            'category' => 'Chaqueta',
            'label' => 'Ejecutiva',
            'description' => 'Chaquetas elegantes para dotaciones corporativas y eventos empresariales.',
            'image' => '../image/placeholder.svg',
            'size' => 'S,M,L,XL',
            'gender' => 'Mujer'
        ],
        [
            'id' => 3,
            'name' => 'Polera técnica',
            'price' => '32.50',
            'category' => 'Polera',
            'label' => 'Básico',
            'description' => 'Poleras corporativas cómodas para entornos activos y eventos empresariales.',
            'image' => '../image/placeholder.svg',
            'size' => 'XS,S,M,L',
            'gender' => 'Unisex'
        ],
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda - Dotaciones Corporativas</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/store.css">
</head>
<body>
    <?php include __DIR__ . '/../assets/navbar.php'; ?>
    <main class="page page-store">
        <section class="section-header">
            <div>
                <small>Tienda</small>
                <h1>Todos los productos de dotación</h1>
            </div>
        </section>

        <section class="store-layout">
            <aside class="filter-sidebar">
                <div class="filter-card compact-filter">
                    <h3>Por tallas</h3>
                    <div class="product-filters compact-grid">
                        <button type="button" class="filter-btn active" data-filter="all">Todas</button>
                        <button type="button" class="filter-btn" data-filter="XS">XS</button>
                        <button type="button" class="filter-btn" data-filter="S">S</button>
                        <button type="button" class="filter-btn" data-filter="M">M</button>
                        <button type="button" class="filter-btn" data-filter="L">L</button>
                        <button type="button" class="filter-btn" data-filter="XL">XL</button>
                    </div>
                </div>
                <div class="filter-card compact-filter">
                    <h3>Por prenda</h3>
                    <div class="product-filters compact-grid">
                        <button type="button" class="category-btn active" data-category="all">Todas</button>
                        <button type="button" class="category-btn" data-category="Camisa">Camisas</button>
                        <button type="button" class="category-btn" data-category="Pantalón">Pantalones</button>
                        <button type="button" class="category-btn" data-category="Chaqueta">Chaquetas</button>
                        <button type="button" class="category-btn" data-category="Polera">Poleras</button>
                    </div>
                </div>
                <div class="filter-card compact-filter">
                    <h3>Por género</h3>
                    <div class="product-filters compact-grid">
                        <button type="button" class="gender-btn active" data-gender="all">Todos</button>
                        <button type="button" class="gender-btn" data-gender="Unisex">Unisex</button>
                        <button type="button" class="gender-btn" data-gender="Hombre">Hombre</button>
                        <button type="button" class="gender-btn" data-gender="Mujer">Mujer</button>
                    </div>
                </div>
                <div class="filter-card compact-filter">
                    <h3>Por presupuesto</h3>
                    <div class="price-filters compact-grid">
                        <button type="button" class="price-btn active" data-price="all">Todos</button>
                        <button type="button" class="price-btn" data-price="0-50">Hasta 50</button>
                        <button type="button" class="price-btn" data-price="50-80">50 - 80</button>
                        <button type="button" class="price-btn" data-price="80-9999">Más de 80</button>
                    </div>
                    <form class="budget-form">
                        <label>
                            Mínimo
                            <input type="number" id="min-budget" min="0" placeholder="0">
                        </label>
                        <label>
                            Máximo
                            <input type="number" id="max-budget" min="0" placeholder="200">
                        </label>
                        <button type="button" id="apply-budget" class="btn-secondary">Aplicar</button>
                    </form>
                </div>
            </aside>
            <div class="store-main">
            <div class="product-control-bar">
                <div class="product-count-banner">
                    <strong id="product-count">Mostrando <?php echo count($products); ?> productos</strong>
                    <button type="button" id="reset-filters" class="btn-secondary">Reiniciar filtros</button>
                </div>
                <div class="no-results-message" id="no-results" style="display: none;">No se encontraron productos con esos filtros.</div>
            </div>
            <section class="product-grid">
            <?php foreach ($products as $product): ?>
                <?php
                    $category = $product['category'] ?? 'Dotación';
                    $label = $product['label'] ?? 'Nuevo';
                    $image = !empty($product['image']) ? $product['image'] : '../image/placeholder.svg';
                    $hoverImage = !empty($product['image_2']) ? $product['image_2'] : (!empty($product['IMAGEN_2']) ? $product['IMAGEN_2'] : '');
                    $description = $product['description'] ?: 'Prenda diseñada para dotaciones empresariales.';
                    $price = number_format((float)($product['price'] ?? 0), 2, ',', '.');
                    $priceValue = (float)($product['price'] ?? 0);
                    $sizes = getProductSizes($product);
                    $sizeList = implode(', ', $sizes);
                    $sizeAttr = implode(',', $sizes);
                    $productId = (int)($product['id'] ?? 0);
                    $gender = $product['gender'] ?? $product['genero'] ?? 'Unisex';
                    $showSizes = isset($product['show_sizes']) ? (bool)$product['show_sizes'] : true;
                ?>
                <article class="product-card" data-id="<?php echo htmlspecialchars($productId); ?>" data-price="<?php echo htmlspecialchars($priceValue); ?>" data-image="<?php echo htmlspecialchars($image); ?>" data-name="<?php echo htmlspecialchars($product['name']); ?>" data-category="<?php echo htmlspecialchars($category); ?>" data-size="<?php echo htmlspecialchars($sizeAttr); ?>" data-gender="<?php echo htmlspecialchars($gender); ?>" data-description="<?php echo htmlspecialchars($description); ?>">
                    <?php if ($productId > 0): ?>
                        <a class="product-card-link" href="product_detail.php?id=<?php echo htmlspecialchars($productId); ?>" aria-label="Ver detalle de <?php echo htmlspecialchars($product['name']); ?>"></a>
                    <?php endif; ?>
                    <div class="product-card-image<?php echo $hoverImage ? ' has-secondary' : ''; ?>" role="button" tabindex="0" aria-label="Ver información de <?php echo htmlspecialchars($product['name']); ?>">
                        <img class="primary-image" src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php if ($hoverImage): ?>
                            <img class="secondary-image" src="<?php echo htmlspecialchars($hoverImage); ?>" alt="Vista alternativa de <?php echo htmlspecialchars($product['name']); ?>">
                        <?php endif; ?>
                    </div>
                    <div class="product-card-body">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    </div>
                    <div class="product-card-footer">
                        <div>
                            <strong>$<?php echo htmlspecialchars($price); ?></strong>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
            </div>
    </main>
    <div class="quick-view-overlay" id="quick-view-overlay" aria-hidden="true">
        <div class="quick-view-modal" role="dialog" aria-modal="true" aria-labelledby="quick-view-title">
            <div class="quick-view-image">
                <img id="quick-view-image" src="" alt="">
            </div>
            <div class="quick-view-modal-content">
                <div class="quick-view-header">
                    <a href="#" class="quick-view-back" id="quick-view-detail-link" aria-label="Ir al detalle del producto">← Ver detalle</a>
                    <button type="button" class="quick-view-close" id="quick-view-close" aria-label="Cerrar vista rápida">×</button>
                </div>
                <span class="product-category" id="quick-view-category"></span>
                <h2 id="quick-view-title"></h2>
                <p id="quick-view-description"></p>
                <div class="quick-view-meta">
                    <strong id="quick-view-price"></strong>
                    <span id="quick-view-sizes"></span>
                </div>
                <div class="quick-view-actions">
                    <button type="button" class="btn-primary" id="quick-view-add">Añadir a la cesta</button>
                    <a href="#" id="quick-view-whats" class="btn-whats">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20.52 3.48A11.91 11.91 0 0 0 12 0C5.37 0 .01 4.99.01 11.16c0 1.96.51 3.82 1.47 5.49L0 24l7.6-1.98a11.06 11.06 0 0 0 4.4.92c6.63 0 12-4.99 12-11.16 0-1.88-.5-3.66-1.48-5.4z" fill="#25D366"/><path d="M17.58 14.1c-.28-.14-1.64-.81-1.9-.9-.26-.1-.45-.14-.64.14s-.73.9-.9 1.08c-.17.18-.33.2-.61.07-.28-.14-1.18-.43-2.25-1.39-.83-.74-1.39-1.66-1.55-1.94-.16-.28-.02-.43.12-.57.12-.12.28-.33.42-.5.15-.17.2-.28.3-.47.1-.18.04-.34-.02-.48-.07-.14-.64-1.54-.88-2.12-.23-.56-.47-.48-.64-.49l-.55-.01c-.18 0-.48.07-.73.34-.25.27-.95.93-.95 2.27 0 1.34.98 2.63 1.12 2.81.14.18 1.94 3.04 4.7 4.27 3.25 1.4 3.25 0 3.83-.02.58-.03 1.64-.66 1.87-1.3.23-.63.23-1.17.16-1.28-.06-.12-.22-.18-.5-.32z" fill="#fff"/></svg>
                        Cotizar
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="toast-message" id="toast-message"></div>
    <?php include __DIR__ . '/../assets/footer.php'; ?>
    <script src="../js/global.js"></script>
    <script src="../js/store.js"></script>
</body>
</html>
