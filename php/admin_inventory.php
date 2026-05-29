<?php
require_once __DIR__ . '/db_connect.php';
require_role('ADMIN');
$inventory = [];
if ($pdo) {
    try {
        $stmt = $pdo->query('SELECT p.NOMBRE AS product_name, p.REFERENCIA AS reference_code, p.CATEGORIA AS category, p.COLOR_CODIGO AS color_code, i.TALLA AS size, i.CANTIDAD AS quantity, i.ULTIMA_ACTUALIZACION AS last_update FROM INVENTARIO i JOIN PRODUCTOS p ON i.ID_PRODUCTO = p.ID_PRODUCTO ORDER BY p.NOMBRE, i.TALLA');
        $inventory = $stmt->fetchAll();
    } catch (Exception $e) {
        $inventory = [];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario - Administrador</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <?php include __DIR__ . '/../assets/navbar.php'; ?>
    <main class="page page-dashboard">
        <section class="dashboard-header">
            <div>
                <span class="eyebrow">Administración</span>
                <h1>Inventario</h1>
                <p>Controla el stock de productos y revisa las existencias de cada categoría.</p>
            </div>
        </section>
        <section class="section-panel">
            <div class="section-header">
                <h2>Productos en inventario</h2>
            </div>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Referencia</th>
                            <th>Categoría</th>
                            <th>Color</th>
                            <th>Talla</th>
                            <th>Cantidad</th>
                            <th>Última actualización</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inventory as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                <td><?php echo htmlspecialchars($item['reference_code'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($item['category'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($item['color_code'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($item['size'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($item['quantity'] ?? '0'); ?></td>
                                <td><?php echo htmlspecialchars($item['last_update'] ?? ''); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/../assets/footer.php'; ?>
    <script src="../js/global.js"></script>
</body>
</html>
