<?php
require_once __DIR__ . '/db_connect.php';
$userId = $_SESSION['user']['id'] ?? null;
$products = [];
$total = 0.0;
if ($pdo && $userId !== null) {
    $stmt = $pdo->prepare('SELECT p.ID_PRODUCTO AS id, p.NOMBRE AS name, p.PRECIO AS price, p.STOCK AS stock, p.IMAGEN AS image, cc.CANTIDAD AS quantity FROM CARRITO_COMPRAS cc JOIN PRODUCTOS p ON cc.ID_PRODUCTO = p.ID_PRODUCTO WHERE cc.ID_USUARIO = ?');
    $stmt->execute([$userId]);
    while ($row = $stmt->fetch()) {
        $quantity = max(1, (int)$row['quantity']);
        $row['quantity'] = $quantity;
        $row['subtotal'] = $quantity * (float)$row['price'];
        $total += $row['subtotal'];
        $products[] = $row;
    }
} else {
    $cart = $_SESSION['cart'] ?? [];
    if ($pdo && !empty($cart)) {
        $ids = array_keys($cart);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT ID_PRODUCTO AS id, NOMBRE AS name, PRECIO AS price, STOCK AS stock, IMAGEN AS image FROM PRODUCTOS WHERE ID_PRODUCTO IN ($placeholders)");
        $stmt->execute($ids);
        while ($row = $stmt->fetch()) {
            $quantity = (int)($cart[$row['id']] ?? 0);
            if ($quantity <= 0) {
                continue;
            }
            $row['quantity'] = $quantity;
            $row['subtotal'] = $quantity * (float)$row['price'];
            $total += $row['subtotal'];
            $products[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de compras - Tienda Virtual</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/cart.css">
</head>
<body>
    <?php include __DIR__ . '/../assets/navbar.php'; ?>
    <main class="page page-cart">
        <section class="cart-header">
            <div>
                <span class="eyebrow">Tu carrito</span>
                <h1>Revisa tus productos antes de comprar</h1>
                <p>Aquí puedes actualizar cantidades, eliminar productos o continuar comprando.</p>
            </div>
            <div class="cart-actions">
                <a href="tienda.php" class="btn-secondary">Seguir comprando</a>
                <?php if (!empty($products)): ?>
                    <a href="cart_action.php?action=clear" class="btn-primary btn-clear">Vaciar carrito</a>
                <?php endif; ?>
            </div>
        </section>
        <?php if (empty($products)): ?>
            <section class="cart-empty">
                <p>No hay productos en el carrito aún.</p>
                <a href="store.php" class="btn-primary">Ver productos</a>
            </section>
        <?php else: ?>
            <section class="cart-grid">
                <div class="cart-list">
                    <?php foreach ($products as $product): ?>
                        <?php $image = !empty($product['image']) ? $product['image'] : '../image/placeholder.svg'; ?>
                        <article class="cart-item">
                            <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <div class="cart-item-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p>Precio unitario: $<?php echo htmlspecialchars(number_format($product['price'], 2, ',', '.')); ?></p>
                                <p>Stock disponible: <?php echo htmlspecialchars($product['stock']); ?></p>
                                <form class="cart-update" action="cart_action.php" method="post">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id']); ?>">
                                    <label>
                                        Cantidad
                                        <input type="number" min="1" max="<?php echo htmlspecialchars($product['stock']); ?>" name="quantity" value="<?php echo htmlspecialchars($product['quantity']); ?>">
                                    </label>
                                    <button class="btn-secondary" type="submit">Actualizar</button>
                                    <a href="cart_action.php?action=remove&id=<?php echo htmlspecialchars($product['id']); ?>" class="btn-secondary btn-remove">Eliminar</a>
                                </form>
                            </div>
                            <div class="cart-item-total">
                                <strong>$<?php echo htmlspecialchars(number_format($product['subtotal'], 2, ',', '.')); ?></strong>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <aside class="cart-summary">
                    <div class="summary-card">
                        <h2>Resumen del carrito</h2>
                        <div class="summary-row">
                            <span>Sub total</span>
                            <strong>$<?php echo htmlspecialchars(number_format($total, 2, ',', '.')); ?></strong>
                        </div>
                        <div class="summary-row summary-total">
                            <span>Total</span>
                            <strong>$<?php echo htmlspecialchars(number_format($total, 2, ',', '.')); ?></strong>
                        </div>
                        <div class="summary-note">
                            <?php if (!is_logged_in()): ?>
                                <p>Inicia sesión para ver tu panel y finalizar la compra.</p>
                            <?php else: ?>
                                <p>Continúa al pago cuando tengas todo listo.</p>
                            <?php endif; ?>
                        </div>
                        <?php if (is_logged_in()): ?>
                            <a href="dashboard.php" class="btn-primary">Ir al dashboard</a>
                        <?php else: ?>
                            <a href="login.php" class="btn-primary">Iniciar sesión</a>
                        <?php endif; ?>
                    </div>
                </aside>
            </section>
        <?php endif; ?>
    </main>
    <?php include __DIR__ . '/../assets/footer.php'; ?>
    <script src="../js/global.js"></script>
    <script src="../js/cart.js"></script>
</body>
</html>
