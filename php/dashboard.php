<?php
require_once __DIR__ . '/db_connect.php';
require_login();
$user = $_SESSION['user'];
$isAdmin = is_admin();
$isClient = is_client();
$ventasMes = 0;
$productosVendidos = 0;
$ingresosEstimados = 0.0;
$productos = [];
$clientesRegistrados = 0;
$inventarioTotal = 0;
$ordenesRecientes = 0;
$uploadMessage = '';
$uploadError = '';
$uploadedImagePath = '';
if ($pdo) {
    try {
        if ($isClient) {
            $stmt = $pdo->prepare('SELECT COUNT(*) AS ventas, COALESCE(SUM(d.CANTIDAD), 0) AS productos_vendidos, COALESCE(SUM(d.CANTIDAD * d.PRECIO), 0) AS ingresos FROM VENTAS v LEFT JOIN DETALLE_VENTA d ON v.ID_VENTA = d.ID_VENTA WHERE v.ID_USUARIO = ? AND v.FECHA >= DATE_SUB(NOW(), INTERVAL 30 DAY)');
            $stmt->execute([$user['id']]);
            $result = $stmt->fetch();
            $ventasMes = $result['ventas'] ?? 0;
            $productosVendidos = $result['productos_vendidos'] ?? 0;
            $ingresosEstimados = $result['ingresos'] ?? 0.0;
            $stmt = $pdo->query('SELECT NOMBRE AS name, STOCK AS stock FROM PRODUCTOS ORDER BY STOCK DESC LIMIT 5');
            $productos = $stmt->fetchAll();
        }
        if ($isAdmin) {
            $stmt = $pdo->query('SELECT COUNT(*) AS total FROM USUARIOS WHERE ROL = "CLIENTE"');
            $clientesRegistrados = $stmt->fetch()['total'] ?? 0;
            $stmt = $pdo->query('SELECT COALESCE(SUM(CANTIDAD), 0) AS total_stock FROM INVENTARIO');
            $inventarioTotal = $stmt->fetch()['total_stock'] ?? 0;
            $stmt = $pdo->query('SELECT COUNT(*) AS total FROM VENTAS WHERE FECHA >= DATE_SUB(NOW(), INTERVAL 30 DAY)');
            $ordenesRecientes = $stmt->fetch()['total'] ?? 0;
        }
    } catch (Exception $e) {
        $ventasMes = $ventasMes;
    }
}

if ($isClient && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_product_image'])) {
    if (!empty($_FILES['product_image']['name']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/client_products';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $fileName = basename($_FILES['product_image']['name']);
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (in_array($fileExt, $allowedExtensions, true)) {
            $safeName = preg_replace('/[^A-Za-z0-9_-]+/', '_', pathinfo($fileName, PATHINFO_FILENAME));
            $targetPath = $uploadDir . '/' . $safeName . '_' . time() . '.' . $fileExt;
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $targetPath)) {
                $uploadedImagePath = '../uploads/client_products/' . basename($targetPath);
                $uploadMessage = 'Imagen cargada con éxito. Tu solicitud se ha enviado.';
            } else {
                $uploadError = 'No se pudo guardar la imagen. Intenta de nuevo.';
            }
        } else {
            $uploadError = 'Solo se permiten imágenes JPG, PNG, WEBP o GIF.';
        }
    } else {
        $uploadError = 'Selecciona una imagen para subir.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Tienda Virtual</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <?php include __DIR__ . '/../assets/navbar.php'; ?>
    <main class="page page-dashboard">
        <section class="dashboard-header">
            <div>
                <span class="eyebrow">Panel de control</span>
                <h1>Hola, <?php echo htmlspecialchars($user['name']); ?></h1>
                <p>Accede a las métricas y secciones según tu rol en el sistema.</p>
            </div>
            <div class="dashboard-chip">
                <span><?php echo htmlspecialchars(ucfirst(strtolower($user['role']))); ?></span>
            </div>
        </section>
        <?php if ($isClient): ?>
            <section class="dashboard-grid">
                <article class="metric-card">
                    <h3>Ventas del mes</h3>
                    <p><?php echo htmlspecialchars($ventasMes); ?></p>
                </article>
                <article class="metric-card">
                    <h3>Productos vendidos</h3>
                    <p><?php echo htmlspecialchars($productosVendidos); ?></p>
                </article>
                <article class="metric-card">
                    <h3>Ingresos estimados</h3>
                    <p>$<?php echo htmlspecialchars(number_format($ingresosEstimados, 2, ',', '.')); ?></p>
                </article>
            </section>
            <section class="section-panel">
                <div class="section-header">
                    <h2>Productos destacados</h2>
                </div>
                <div class="panel-list">
                    <?php foreach ($productos as $item): ?>
                        <article class="panel-item">
                            <div>
                                <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                <p>Stock restante: <?php echo htmlspecialchars($item['stock']); ?></p>
                            </div>
                            <span class="badge">Activo</span>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
            <section class="section-panel admin-actions">
                <div class="panel-actions">
                    <a href="product_manage.php" class="btn-primary">Gestionar productos</a>
                </div>
            </section>
            <section class="section-panel upload-section">
                <div class="section-header">
                    <h2>Solicitar dotación con imagen</h2>
                </div>
                <?php if ($uploadMessage): ?>
                    <div class="alert alert-secondary"><?php echo htmlspecialchars($uploadMessage); ?></div>
                <?php endif; ?>
                <?php if ($uploadError): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($uploadError); ?></div>
                <?php endif; ?>
                <form class="upload-form" action="dashboard.php" method="post" enctype="multipart/form-data">
                    <label>
                        Nombre del producto
                        <input type="text" name="product_name" required>
                    </label>
                    <label>
                        Descripción
                        <textarea name="product_description" rows="4"></textarea>
                    </label>
                    <label>
                        Subir imagen del producto
                        <input type="file" name="product_image" accept="image/*" required>
                    </label>
                    <button type="submit" name="submit_product_image" class="btn-primary">Enviar solicitud</button>
                </form>
                <?php if ($uploadedImagePath): ?>
                    <div class="upload-preview">
                        <h3>Vista previa cargada</h3>
                        <img src="<?php echo htmlspecialchars($uploadedImagePath); ?>" alt="Imagen solicitada">
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>
        <?php if ($isAdmin): ?>
            <section class="dashboard-grid">
                <article class="metric-card">
                    <h3>Clientes registrados</h3>
                    <p><?php echo htmlspecialchars($clientesRegistrados); ?></p>
                </article>
                <article class="metric-card">
                    <h3>Inventario total</h3>
                    <p><?php echo htmlspecialchars($inventarioTotal); ?> unidades</p>
                </article>
                <article class="metric-card">
                    <h3>Órdenes recientes</h3>
                    <p><?php echo htmlspecialchars($ordenesRecientes); ?></p>
                </article>
            </section>
            <section class="section-panel admin-actions">
                <div class="panel-actions">
                    <a href="product_manage.php" class="btn-primary">Gestionar productos</a>
                    <a href="user_manage.php" class="btn-secondary">Gestionar usuarios</a>
                    <a href="admin_inventory.php" class="btn-secondary">Revisar inventario</a>
                </div>
            </section>
        <?php endif; ?>
    </main>
    <?php include __DIR__ . '/../assets/footer.php'; ?>
    <script src="../js/global.js"></script>
    <script src="../js/dashboard.js"></script>
</body>
</html>
