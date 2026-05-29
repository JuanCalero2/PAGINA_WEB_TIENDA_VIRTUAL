<?php
require_once __DIR__ . '/db_connect.php';

$productId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$product = null;
$hasImage2 = $pdo ? db_has_column($pdo, 'PRODUCTOS', 'IMAGEN_2') : false;
$hasShowSizes = $pdo ? db_has_column($pdo, 'PRODUCTOS', 'MUESTRA_TALLAS') : false;
$hasColorCode = $pdo ? db_has_column($pdo, 'PRODUCTOS', 'COLOR_CODIGO') : false;

$inventoryRows = [];
if ($pdo && $productId > 0) {
    try {
        $select = 'SELECT ID_PRODUCTO AS id, NOMBRE AS name, DESCRIPCION AS description, PRECIO AS price, STOCK AS stock, IMAGEN AS image, CATEGORIA AS category, TALLA AS size, GENERO AS gender, REFERENCIA AS reference';
        if ($hasImage2) {
            $select .= ', IMAGEN_2 AS image_2, IMAGEN_3 AS image_3, IMAGEN_4 AS image_4';
        }
        if ($hasShowSizes) {
            $select .= ', MUESTRA_TALLAS AS show_sizes';
        }
        if ($hasColorCode) {
            $select .= ', COLOR_CODIGO AS color_code';
        }
        $stmt = $pdo->prepare($select . ' FROM PRODUCTOS WHERE ID_PRODUCTO = ?');
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        if ($product) {
            $stmt = $pdo->prepare('SELECT TALLA AS size, CANTIDAD AS quantity FROM INVENTARIO WHERE ID_PRODUCTO = ? ORDER BY TALLA');
            $stmt->execute([$productId]);
            $inventoryRows = $stmt->fetchAll();
        }
    } catch (Exception $e) {
        $product = null;
    }
}

function getStaticProduct(int $id): ?array
{
    $defaults = [
        0 => [
            'id' => 0,
            'name' => 'Camisa corporativa',
            'description' => 'Camisas empresariales para dotaciones con acabado fino y tejido transpirable.',
            'price' => '54.99',
            'stock' => 12,
            'image' => '../image/placeholder.svg',
            'category' => 'Camisa',
            'label' => 'Clásico',
            'size' => 'S,M,L,XL',
            'colors' => 'Blanco, Azul, Gris',
            'material' => 'Poliéster-cotton suave',
            'usage' => 'Ideal para equipos administrativos y atención al cliente',
        ],
        1 => [
            'id' => 1,
            'name' => 'Pantalón industrial',
            'description' => 'Pantalones de trabajo diseñados para comodidad y durabilidad.',
            'price' => '72.00',
            'stock' => 8,
            'image' => '../image/placeholder.svg',
            'category' => 'Pantalón',
            'label' => 'Resistente',
            'size' => 'M,L,XL',
            'colors' => 'Negro, Gris oscuro',
            'material' => 'Mezcla de algodón reforzado',
            'usage' => 'Perfecto para talleres y personal de logística',
        ],
        2 => [
            'id' => 2,
            'name' => 'Chaqueta ejecutiva',
            'description' => 'Chaquetas elegantes para dotaciones corporativas y eventos empresariales.',
            'price' => '98.00',
            'stock' => 10,
            'image' => '../image/placeholder.svg',
            'category' => 'Chaqueta',
            'label' => 'Ejecutiva',
            'size' => 'S,M,L,XL',
            'colors' => 'Azul marino, Negro',
            'material' => 'Sarga suave con interior térmico',
            'usage' => 'Recomendado para recepción, gerencia y eventos corporativos',
        ],
        3 => [
            'id' => 3,
            'name' => 'Polera técnica',
            'description' => 'Poleras corporativas cómodas para entornos activos y eventos empresariales.',
            'price' => '32.50',
            'stock' => 20,
            'image' => '../image/placeholder.svg',
            'category' => 'Polera',
            'label' => 'Básico',
            'size' => 'XS,S,M,L',
            'colors' => 'Blanco, Negro, Verde militar',
            'material' => 'Tejido técnico transpirable',
            'usage' => 'Ideal para personal de campo y actividades comerciales',
        ],
    ];

    return $defaults[$id] ?? null;
}

if (!$product) {
    $fallback = getStaticProduct($productId);
    if ($fallback) {
        $product = $fallback;
    }
}

if (!$product) {
    header('Location: tienda.php');
    exit;
}

function getProductSizes(array $product): array
{
    if (!empty($product['size'])) {
        return array_map('trim', explode(',', $product['size']));
    }
    if (!empty($product['talla'])) {
        return array_map('trim', explode(',', $product['talla']));
    }
    return ['S', 'M', 'L'];
}

function getProductSizeInventory(array $product, array $inventoryRows = []): array
{
    if (!empty($inventoryRows)) {
        $inventory = [];
        foreach ($inventoryRows as $row) {
            $label = trim($row['size'] ?? '');
            if ($label === '') {
                continue;
            }
            $inventory[$label] = isset($row['quantity']) && $row['quantity'] !== null ? (int)$row['quantity'] : null;
        }
        if (!empty($inventory)) {
            return $inventory;
        }
    }

    $sizeValue = $product['size'] ?? $product['TALLA'] ?? '';
    if (empty($sizeValue) && !empty($product['talla'])) {
        $sizeValue = $product['talla'];
    }
    $items = array_filter(array_map('trim', explode(',', $sizeValue)));
    $inventory = [];
    foreach ($items as $item) {
        if ($item === '') {
            continue;
        }
        if (strpos($item, ':') !== false) {
            [$label, $qty] = array_map('trim', explode(':', $item, 2));
            $inventory[$label] = is_numeric($qty) ? (int)$qty : null;
        } else {
            $inventory[$item] = null;
        }
    }
    return $inventory;
}

$colors = [];
if (!empty($product['colors'])) {
    $colors = array_map('trim', explode(',', $product['colors']));
} elseif (!empty($product['COLORES'])) {
    $colors = array_map('trim', explode(',', $product['COLORES']));
}

$material = $product['material'] ?? $product['MATERIAL'] ?? 'Tejido resistente y acabado profesional.';
$usage = $product['usage'] ?? $product['USO'] ?? 'Perfecto para dotaciones corporativas y equipos de trabajo.';
$screen = $product['screen'] ?? $product['PANTALLA'] ?? null;
$reference = $product['reference'] ?? $product['REFERENCE'] ?? $product['REFERENCIA'] ?? $product['referencia'] ?? 'N/A';
$showSizes = isset($product['show_sizes']) ? (bool)$product['show_sizes'] : true;
$sizeInventory = getProductSizeInventory($product, $inventoryRows);
$sizeList = implode(', ', getProductSizes($product));
$colorCode = $product['color_code'] ?? $product['COLOR_CODIGO'] ?? '';
$rawDescription = $product['description'] ?? $product['DESCRIPCION'] ?? '';
$description = trim((string)$rawDescription) !== '' ? $rawDescription : 'Descripción detallada del producto corporativo.';
$price = number_format((float) ($product['price'] ?? $product['PRECIO'] ?? 0), 2, ',', '.');
$image = !empty($product['image']) ? $product['image'] : ($product['IMAGEN'] ?? '../image/placeholder.svg');
$galleryImages = [
    $image,
    !empty($product['image_2']) ? $product['image_2'] : ($product['IMAGEN_2'] ?? $image),
    !empty($product['image_3']) ? $product['image_3'] : ($product['IMAGEN_3'] ?? $image),
    !empty($product['image_4']) ? $product['image_4'] : ($product['IMAGEN_4'] ?? $image),
];
$category = $product['category'] ?? $product['CATEGORIA'] ?? 'Dotación';
$label = $product['label'] ?? $product['ETIQUETA'] ?? 'Especial';
$stock = $product['stock'] ?? $product['STOCK'] ?? 0;
$name = $product['name'] ?? $product['NOMBRE'] ?? 'Producto corporativo';
$description = $product['description'] ?? $product['DESCRIPCION'] ?? 'Descripción detallada del producto corporativo.';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle - <?php echo htmlspecialchars($name); ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/store.css">
</head>
<body>
    <?php include __DIR__ . '/../assets/navbar.php'; ?>
    <main class="page page-detail">
        <section class="section-header">
            <small>Detalle del producto</small>
            <h1><?php echo htmlspecialchars($name); ?></h1>
        </section>
        <section class="detail-grid">
            <div class="detail-image">
                <a href="tienda.php" class="detail-back-link" aria-label="Volver a la tienda">← Volver a la tienda</a>
                <img id="detail-main-image" src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($name); ?>">
                <div class="detail-gallery" id="detail-gallery">
                    <?php foreach ($galleryImages as $index => $galleryImage): ?>
                        <button type="button" class="detail-thumb<?php echo $index === 0 ? ' active' : ''; ?>" data-image="<?php echo htmlspecialchars($galleryImage); ?>" aria-label="Vista <?php echo $index + 1; ?>">
                            <img src="<?php echo htmlspecialchars($galleryImage); ?>" alt="Vista <?php echo $index + 1; ?> de <?php echo htmlspecialchars($name); ?>">
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="detail-info">
                <div class="product-badge">
                    <span><?php echo htmlspecialchars($label); ?></span>
                </div>
                <p class="detail-category"><?php echo htmlspecialchars($category); ?></p>
                <p class="detail-price"><strong>$<?php echo htmlspecialchars($price); ?></strong></p>
                <p class="detail-summary"><?php echo htmlspecialchars($description); ?></p>
                <?php if ($showSizes && !empty($sizeInventory)): ?>
                    <?php
                        $defaultSize = '';
                        foreach ($sizeInventory as $sizeLabel => $sizeQty) { $defaultSize = $sizeLabel; break; }
                        $availableSizesCount = 0;
                        foreach ($sizeInventory as $sizeQty) {
                            if ($sizeQty === null) {
                                if ($stock > 0) {
                                    $availableSizesCount++;
                                }
                            } elseif ($sizeQty > 0) {
                                $availableSizesCount++;
                            }
                        }
                    ?>
                    
                <?php endif; ?>
                <div class="detail-specs">
                    <?php if ($colorCode): ?>
                        <div class="spec-item">
                            <strong>Color</strong>
                            <span><?php echo htmlspecialchars($colorCode); ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="spec-item">
                        <strong>Colores</strong>
                        <span><?php echo htmlspecialchars($colors ? implode(', ', $colors) : 'Disponible bajo pedido'); ?></span>
                    </div>
                    <?php if ($screen): ?>
                        <div class="spec-item">
                            <strong>Pantalla / Display</strong>
                            <span><?php echo htmlspecialchars($screen); ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="spec-item">
                        <strong>Código de referencia</strong>
                        <span><?php echo htmlspecialchars($reference); ?></span>
                    </div>
                    <div class="spec-item">
                        <strong>Material</strong>
                        <span><?php echo htmlspecialchars($material); ?></span>
                    </div>
                    <div class="spec-item">
                        <strong>Uso recomendado</strong>
                        <span><?php echo htmlspecialchars($usage); ?></span>
                    </div>
                    <div class="detail-size-selector" data-general-stock="<?php echo $stock > 0 ? '1' : '0'; ?>">
                        <strong>Selecciona una talla</strong>
                        <div class="size-button-grid" id="detail-size-buttons">
                            <?php foreach ($sizeInventory as $sizeLabel => $sizeQty): ?>
                                <button type="button" class="size-select-button<?php echo $sizeLabel === $defaultSize ? ' active' : ''; ?>" data-size="<?php echo htmlspecialchars($sizeLabel); ?>" data-quantity="<?php echo htmlspecialchars($sizeQty !== null ? (int)$sizeQty : ''); ?>">
                                    <?php echo htmlspecialchars($sizeLabel); ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <p class="size-availability detail-size-count" id="detail-size-count">Hay <?php echo htmlspecialchars($availableSizesCount); ?> talla<?php echo $availableSizesCount === 1 ? '' : 's'; ?> disponibles.</p>
                        <p class="size-availability" id="detail-size-availability">Selecciona una talla para ver la disponibilidad.</p>
                    </div>
                </div>
                <div class="detail-actions">
                    <?php if ($stock > 0): ?>
                        <form action="cart_action.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($productId); ?>">
                            <button class="btn-primary" type="submit">Agregar al carrito</button>
                        </form>
                    <?php else: ?>
                        <button class="btn-primary" type="button" disabled>Producto sin stock</button>
                    <?php endif; ?>
                    <a href="https://wa.me/?text=<?php echo urlencode('Hola, quiero cotizar este producto: ' . $name); ?>" class="btn-whats btn-whats-alt" target="_blank" rel="noopener noreferrer">
                        <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.272-.1-.47-.148-.67.15-.197.297-.768.967-.94 1.165-.173.198-.347.223-.644.075-.297-.149-1.255-.463-2.39-1.475-.885-.788-1.48-1.761-1.655-2.06-.173-.298-.018-.459.13-.607.133-.13.297-.337.446-.506.15-.17.198-.296.297-.496.099-.198.05-.372-.025-.52-.075-.148-.67-1.619-.92-2.221-.242-.584-.487-.505-.67-.515l-.573-.01c-.198-.003-.41.075-.625.372s-.82.9-.82 2.193.84 2.545.96 2.724c.12.178 1.68 2.72 4.075 3.814 2.4 1.097 2.4.822 2.83.77.43-.05 1.758-.72 2.03-1.421.272-.704.272-1.308.19-1.43-.083-.123-.307-.199-.63-.347zm-5.44 7.618c-3.197 0-5.83-2.588-5.83-5.783 0-1.018.268-2.014.777-2.897l-1.02-3.743 3.839 1.01A5.761 5.761 0 0 1 12 4.82c3.197 0 5.83 2.588 5.83 5.783 0 3.196-2.633 5.783-5.83 5.783z" fill="#fff"/></svg>
                        Cotizar
                    </a>
                </div>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/../assets/footer.php'; ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mainImage = document.getElementById('detail-main-image');
            const thumbs = document.querySelectorAll('.detail-thumb');
            thumbs.forEach(thumb => {
                thumb.addEventListener('click', function () {
                    const imageUrl = this.dataset.image;
                    if (!imageUrl || !mainImage) return;
                    mainImage.src = imageUrl;
                    thumbs.forEach(button => button.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            const sizeButtons = document.querySelectorAll('.size-select-button');
            const sizeAvailability = document.getElementById('detail-size-availability');
            const sizeCount = document.getElementById('detail-size-count');
            const detailSizeSelector = document.querySelector('.detail-size-selector');
            const hasGeneralStock = detailSizeSelector ? detailSizeSelector.dataset.generalStock === '1' : false;

            function getAvailableSizeCount() {
                return Array.from(sizeButtons).reduce((count, button) => {
                    const quantity = button.dataset.quantity;
                    if (quantity === undefined || quantity === '') {
                        return hasGeneralStock ? count + 1 : count;
                    }
                    return parseInt(quantity, 10) > 0 ? count + 1 : count;
                }, 0);
            }

            function updateSizeState(selectedButton) {
                if (!selectedButton || !sizeAvailability) return;
                sizeButtons.forEach(button => button.classList.toggle('active', button === selectedButton));
                const sizeLabel = selectedButton.dataset.size;
                const quantity = selectedButton.dataset.quantity;
                const availableSizes = getAvailableSizeCount();
                if (sizeCount) {
                    sizeCount.textContent = `Hay ${availableSizes} talla${availableSizes === 1 ? '' : 's'} disponibles.`;
                }
                if (quantity !== undefined && quantity !== '') {
                    const available = parseInt(quantity, 10);
                    sizeAvailability.textContent = available > 0
                        ? `Disponible: ${available} unidad${available === 1 ? '' : 'es'} en talla ${sizeLabel}.`
                        : `Sin stock en talla ${sizeLabel}.`;
                } else {
                    sizeAvailability.textContent = hasGeneralStock
                        ? `Stock general disponible para talla ${sizeLabel}.`
                        : `Sin stock general disponible para talla ${sizeLabel}.`;
                }
            }

            if (sizeButtons.length > 0) {
                sizeButtons.forEach(button => {
                    button.addEventListener('click', () => updateSizeState(button));
                });
                updateSizeState(sizeButtons[0]);
            }
        });
    </script>
</body>
</html>
