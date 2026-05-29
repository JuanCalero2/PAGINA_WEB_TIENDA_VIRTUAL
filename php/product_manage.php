<?php
require_once __DIR__ . '/db_connect.php';
require_login();
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;
$providers = [];
$products = [];
$productError = $_SESSION['product_error'] ?? null;
$productMessage = $_SESSION['product_message'] ?? null;
unset($_SESSION['product_error'], $_SESSION['product_message']);
$hasShowSizes = $pdo ? db_has_column($pdo, 'PRODUCTOS', 'MUESTRA_TALLAS') : false;
$hasExtraImages = $pdo ? db_has_column($pdo, 'PRODUCTOS', 'IMAGEN_2') : false;
$hasColorCode = $pdo ? db_has_column($pdo, 'PRODUCTOS', 'COLOR_CODIGO') : false;
if ($pdo) {
    try {
        $stmt = $pdo->query('SELECT ID_PROVEEDOR AS id, NOMBRE AS name FROM PROVEEDORES ORDER BY NOMBRE');
        $providers = $stmt->fetchAll();
        $selectProducts = 'SELECT ID_PRODUCTO AS id, NOMBRE AS name, DESCRIPCION AS description, PRECIO AS price, STOCK AS stock, IMAGEN AS image, CATEGORIA AS category, TALLA AS size, GENERO AS gender, ID_PROVEEDOR AS provider_id, REFERENCIA AS reference_code';
        if ($hasShowSizes) {
            $selectProducts .= ', MUESTRA_TALLAS AS show_sizes';
        }
        if ($hasColorCode) {
            $selectProducts .= ', COLOR_CODIGO AS color_code';
        }
        if ($hasExtraImages) {
            $selectProducts .= ', IMAGEN_2 AS image_2, IMAGEN_3 AS image_3, IMAGEN_4 AS image_4';
        }
        $stmt = $pdo->query($selectProducts . ' FROM PRODUCTOS ORDER BY FECHA_CREACION DESC');
        $products = $stmt->fetchAll();
        $categories = array_values(array_unique(array_filter(array_map(function ($item) {
            return trim($item['category'] ?? '');
        }, $products))));
        sort($categories, SORT_FLAG_CASE | SORT_STRING);
        $totalProducts = count($products);
        $totalCategories = count($categories);
        $productsWithSizes = 0;
        foreach ($products as $item) {
            if (isset($item['show_sizes']) && $item['show_sizes']) {
                $productsWithSizes++;
            }
        }
        if ($productId > 0) {
            $selectSingle = $selectProducts . ' FROM PRODUCTOS WHERE ID_PRODUCTO = ?';
            $stmt = $pdo->prepare($selectSingle);
            $stmt->execute([$productId]);
            $product = $stmt->fetch();
        }
    } catch (Exception $e) {
        $products = [];
        $providers = [];
        $product = null;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de productos - Tienda Virtual</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/manage.css">
    <script src="../js/manage.js" defer></script>
</head>
<body>
    <?php include __DIR__ . '/../assets/navbar.php'; ?>
    <main class="page page-manage">
        <section class="manage-header">
            <div>
                <span class="eyebrow">Administrar productos</span>
                <h1><?php echo $product ? 'Editar producto' : 'Agregar producto'; ?></h1>
                <p>Desde aquí puedes crear, actualizar o eliminar productos de la tienda.</p>
                <?php if ($productError): ?>
                    <div class="alert alert-error" style="margin-top:16px; padding:14px 18px; border-radius:14px; background:#fee2e2; color:#991b1b;"><?php echo htmlspecialchars($productError); ?></div>
                <?php endif; ?>
                <?php if ($productMessage): ?>
                    <div class="alert alert-secondary" style="margin-top:16px; padding:14px 18px; border-radius:14px; background:#f8fafc; color:#0f172a;"><?php echo htmlspecialchars($productMessage); ?></div>
                <?php endif; ?>
            </div>
            <?php if (isset($totalProducts)): ?>
                <div class="manage-summary-grid">
                    <div class="summary-card">
                        <span>Total de productos</span>
                        <strong><?php echo htmlspecialchars($totalProducts); ?></strong>
                    </div>
                    <div class="summary-card">
                        <span>Categorías</span>
                        <strong><?php echo htmlspecialchars($totalCategories); ?></strong>
                    </div>
                    <div class="summary-card">
                        <span>Productos con tallas</span>
                        <strong><?php echo htmlspecialchars($productsWithSizes); ?></strong>
                    </div>
                </div>
            <?php endif; ?>
        </section>
        <section class="manage-grid">
            <aside class="manage-form">
                <form action="product_action.php" method="post">
                    <input type="hidden" name="action" value="<?php echo $product ? 'update' : 'create'; ?>">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id'] ?? 0); ?>">
                    <label>
                        Nombre del producto
                        <input type="text" name="name" required value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>">
                    </label>
                    <label>
                        Código de referencia
                        <input type="text" name="reference_code" value="<?php echo htmlspecialchars($product['reference_code'] ?? ''); ?>" placeholder="Ej: REF-1234">
                    </label>
                    <label>
                        Descripción
                        <textarea name="description" required><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                    </label>
                    <label>
                        Precio
                        <input type="number" step="0.01" min="0" name="price" required value="<?php echo htmlspecialchars($product['price'] ?? '0.00'); ?>">
                    </label>
                    <label>
                        Stock
                        <input type="number" min="0" name="stock" required value="<?php echo htmlspecialchars($product['stock'] ?? '0'); ?>">
                    </label>
                    <label>
                        Imagen (URL)
                        <input type="text" name="image" value="<?php echo htmlspecialchars($product['image'] ?? ''); ?>">
                    </label>
                    <label>
                        Categoría
                        <input type="text" name="category" value="<?php echo htmlspecialchars($product['category'] ?? ''); ?>">
                    </label>
                    <?php if ($hasColorCode): ?>
                        <label>
                            Color (código)
                            <input type="text" name="color_code" value="<?php echo htmlspecialchars($product['color_code'] ?? ''); ?>" placeholder="Ej: 0018">
                            <small>Asigna un código de color para el producto (por ejemplo blanco = 0018).</small>
                        </label>
                    <?php endif; ?>
                    <label>
                        Tallas (separadas por comas o con cantidades)
                        <input id="size-input" type="text" name="size" value="<?php echo htmlspecialchars($product['size'] ?? ''); ?>" placeholder="S:5,M:3,L:2 o S,M,L,XL">
                        <small>Ejemplo: <code>S:5,M:3,L:2</code> guarda stock por talla. Si usas solo tallas, la cantidad se gestiona con el stock general.</small>
                    </label>
                    <div class="size-quantity-panel" id="size-quantity-panel">
                        <div class="size-quantity-header">
                            <span>Inventario por talla</span>
                            <span id="size-selected-message" class="size-selected-message">Selecciona una talla para ver disponibilidad.</span>
                        </div>
                        <div id="size-quantity-list" class="size-quantity-list"></div>
                    </div>
                    <?php if ($hasShowSizes): ?>
                        <label class="checkbox-field">
                            <input type="checkbox" name="show_sizes" value="1" <?php echo isset($product['show_sizes']) && $product['show_sizes'] ? 'checked' : ''; ?>>
                            Mostrar tallas en la tienda
                        </label>
                    <?php endif; ?>
                    <?php if ($hasExtraImages): ?>
                        <label>
                            Imagen secundaria (URL)
                            <input type="text" name="image_2" value="<?php echo htmlspecialchars($product['image_2'] ?? ''); ?>" placeholder="URL de imagen trasera o ángulo alternativo">
                            <small>Usa esta imagen para la vista trasera o una segunda perspectiva de la prenda.</small>
                        </label>
                        <label>
                            Imagen adicional 3 (URL)
                            <input type="text" name="image_3" value="<?php echo htmlspecialchars($product['image_3'] ?? ''); ?>" placeholder="URL de imagen lateral o detalle">
                            <small>Usa esta imagen para un ángulo lateral o un detalle del producto.</small>
                        </label>
                        <label>
                            Imagen adicional 4 (URL)
                            <input type="text" name="image_4" value="<?php echo htmlspecialchars($product['image_4'] ?? ''); ?>" placeholder="URL de imagen adicional">
                            <small>Usa esta imagen para otra vista alternativa o un close-up de la prenda.</small>
                        </label>
                    <?php endif; ?>
                    <label>
                        Género
                        <select name="gender">
                            <option value="Unisex" <?php echo isset($product['gender']) && $product['gender'] === 'Unisex' ? 'selected' : ''; ?>>Unisex</option>
                            <option value="Hombre" <?php echo isset($product['gender']) && $product['gender'] === 'Hombre' ? 'selected' : ''; ?>>Hombre</option>
                            <option value="Mujer" <?php echo isset($product['gender']) && $product['gender'] === 'Mujer' ? 'selected' : ''; ?>>Mujer</option>
                        </select>
                    </label>
                    <label>
                        Proveedor
                        <select name="provider_id">
                            <option value="">-- Selecciona proveedor --</option>
                            <?php foreach ($providers as $provider): ?>
                                <option value="<?php echo htmlspecialchars($provider['id']); ?>" <?php echo isset($product['provider_id']) && $product['provider_id'] == $provider['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($provider['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <button class="btn-primary" type="submit"><?php echo $product ? 'Actualizar producto' : 'Crear producto'; ?></button>
                    <?php if ($product): ?>
                        <a class="btn-secondary btn-delete" href="product_action.php?action=delete&id=<?php echo htmlspecialchars($product['id']); ?>">Eliminar producto</a>
                        <a class="btn-secondary" href="product_manage.php">Cancelar edición</a>
                    <?php endif; ?>
                </form>
            </aside>
            <section class="manage-table">
                <div class="section-header">
                    <h2>Lista de productos</h2>
                </div>
                <div class="manage-filters">
                    <label>
                        Referencia
                        <input type="search" id="filter-reference" placeholder="Buscar por referencia">
                    </label>
                    <label>
                        Prenda
                        <input type="search" id="filter-name" placeholder="Buscar por nombre de producto">
                    </label>
                    <label>
                        Categoría
                        <select id="filter-category">
                            <option value="all">Todas</option>
                            <?php foreach ($categories ?? [] as $categoryOption): ?>
                                <?php if ($categoryOption !== ''): ?>
                                    <option value="<?php echo htmlspecialchars(strtolower($categoryOption)); ?>"><?php echo htmlspecialchars($categoryOption); ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>
                        Tallas
                        <input type="search" id="filter-size" placeholder="Ej: S, M, L">
                    </label>
                </div>
                <?php if (!empty($products)): ?>
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Referencia</th>
                                    <th>Categoría</th>
                                    <?php if ($hasColorCode): ?>
                                        <th>Color</th>
                                    <?php endif; ?>
                                    <th>Género</th>
                                    <th>Talla</th>
                                    <?php if ($hasShowSizes): ?>
                                        <th>Ver tallas</th>
                                    <?php endif; ?>
                                    <th>Precio</th>
                                    <th>Stock</th>
                                    <th>Proveedor</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['id']); ?></td>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td><?php echo htmlspecialchars($item['reference_code'] ?? ''); ?></td>
                                        <td><?php echo htmlspecialchars($item['category'] ?? 'N/A'); ?></td>
                                        <?php if ($hasColorCode): ?>
                                            <td><?php echo htmlspecialchars($item['color_code'] ?? ''); ?></td>
                                        <?php endif; ?>
                                        <td><?php echo htmlspecialchars($item['gender'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($item['size'] ?? 'N/A'); ?></td>
                                        <?php if ($hasShowSizes): ?>
                                            <td><?php echo isset($item['show_sizes']) && $item['show_sizes'] ? 'Sí' : 'No'; ?></td>
                                        <?php endif; ?>
                                        <td>$<?php echo htmlspecialchars(number_format($item['price'], 2, ',', '.')); ?></td>
                                        <td><?php echo htmlspecialchars($item['stock']); ?></td>
                                        <td><?php echo htmlspecialchars($item['provider_id'] ?? 'N/A'); ?></td>
                                        <td>
                                            <a class="link-action" href="product_manage.php?id=<?php echo htmlspecialchars($item['id']); ?>">Editar</a>
                                            <a class="link-action link-delete" href="product_action.php?action=delete&id=<?php echo htmlspecialchars($item['id']); ?>">Eliminar</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-empty" id="filter-no-results" style="display:none;">No hay productos que coincidan con los filtros.</div>
                <?php else: ?>
                    <p>No hay productos registrados todavía.</p>
                <?php endif; ?>
            </section>
        </section>
    </main>
    <?php include __DIR__ . '/../assets/footer.php'; ?>
</body>
</html>
