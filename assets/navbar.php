<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../php/db_connect.php';
$current = basename($_SERVER['PHP_SELF']);
$userName = $_SESSION['user']['name'] ?? null;
$role = $_SESSION['user']['role'] ?? null;
$cartCount = 0;
if (!empty($_SESSION['user']['id']) && $pdo) {
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(CANTIDAD), 0) AS total FROM CARRITO_COMPRAS WHERE ID_USUARIO = ?');
    $stmt->execute([$_SESSION['user']['id']]);
    $cartCount = (int)$stmt->fetchColumn();
} else {
    $cartCount = array_sum($_SESSION['cart'] ?? []);
}
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<nav class="site-nav">
    <div class="nav-brand">
        <a href="../php/inicio.php">
            <img src="../image/NCS.png" alt="NCS Dotaciones">
        </a>
    </div>
    <ul class="nav-links">
        <?php if (!$userName): ?>
            <li><a href="../php/inicio.php" class="<?php echo $current === 'inicio.php' ? 'active' : ''; ?>">Inicio</a></li>
            <li><a href="../php/nosotros.php" class="<?php echo $current === 'nosotros.php' ? 'active' : ''; ?>">Nosotros</a></li>
            <li><a href="../php/contacto.php" class="<?php echo $current === 'contacto.php' ? 'active' : ''; ?>">Contacto</a></li>
            <li><a href="../php/tienda.php" class="<?php echo $current === 'tienda.php' ? 'active' : ''; ?>">Tienda</a></li>
            <li class="nav-icon">
                <a href="../php/cart.php" class="<?php echo $current === 'cart.php' ? 'active' : ''; ?>" aria-label="Carrito de compras">
                    <i class="bi bi-cart3" aria-hidden="true"></i>
                    <span class="cart-count"><?php echo htmlspecialchars($cartCount); ?></span>
                </a>
            </li>
            <li class="nav-login"><a href="../php/login.php" class="<?php echo $current === 'login.php' ? 'active' : ''; ?>" aria-label="Iniciar sesión"><i class="bi bi-person-fill"></i></a></li>
        <?php else: ?>
            <?php if (strtoupper($role) === 'ADMIN'): ?>
                <li class="nav-icon">
                    <a href="../php/cart.php" class="<?php echo $current === 'cart.php' ? 'active' : ''; ?>" aria-label="Carrito de compras">
                        <i class="bi bi-cart3" aria-hidden="true"></i>
                        <span class="cart-count"><?php echo htmlspecialchars($cartCount); ?></span>
                    </a>
                </li>
                <li><a href="../php/product_manage.php" class="<?php echo $current === 'product_manage.php' ? 'active' : ''; ?>">Gestionar productos</a></li>
                <li><a href="../php/user_manage.php" class="<?php echo $current === 'user_manage.php' ? 'active' : ''; ?>">Gestionar usuarios</a></li>
                <li><a href="../php/admin_inventory.php" class="<?php echo $current === 'admin_inventory.php' ? 'active' : ''; ?>">Revisar inventario</a></li>
            <?php else: ?>
                <li class="nav-icon">
                    <a href="../php/cart.php" class="<?php echo $current === 'cart.php' ? 'active' : ''; ?>" aria-label="Carrito de compras">
                        <i class="bi bi-cart3" aria-hidden="true"></i>
                        <span class="cart-count"><?php echo htmlspecialchars($cartCount); ?></span>
                    </a>
                </li>
                <li><a href="../php/inicio.php" class="<?php echo $current === 'inicio.php' ? 'active' : ''; ?>">Inicio</a></li>
                <li><a href="../php/tienda.php" class="<?php echo $current === 'tienda.php' ? 'active' : ''; ?>">Tienda</a></li>
            <?php endif; ?>
            <li class="nav-login"><a href="../php/logout.php" aria-label="Cerrar sesión"><i class="bi bi-box-arrow-right"></i></a></li>
        <?php endif; ?>
    </ul>
</nav>
