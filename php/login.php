<?php
require_once __DIR__ . '/db_connect.php';
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($email === '' || $password === '') {
        $error = 'Por favor completa todos los campos.';
    } elseif (!$pdo) {
        $error = 'No se pudo conectar con la base de datos. Verifica la configuración en db_connect.php.';
    } else {
        $statement = $pdo->prepare('SELECT ID_USUARIO AS id, NOMBRE AS name, ROL AS role FROM USUARIOS WHERE EMAIL = ? AND (PASSWORD = ? OR PASSWORD = SHA2(?, 256)) LIMIT 1');
        $statement->execute([$email, $password, $password]);
        $user = $statement->fetch();
        if ($user) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'role' => $user['role'],
                'email' => $email,
            ];
            if (!empty($_SESSION['cart']) && $pdo) {
                try {
                    $pdo->beginTransaction();
                    foreach ($_SESSION['cart'] as $productId => $qty) {
                        $productId = (int)$productId;
                        $qty = max(1, (int)$qty);
                        $stmt = $pdo->prepare('SELECT CANTIDAD FROM CARRITO_COMPRAS WHERE ID_USUARIO = ? AND ID_PRODUCTO = ? LIMIT 1');
                        $stmt->execute([$user['id'], $productId]);
                        $existing = $stmt->fetch();
                        if ($existing) {
                            $newQuantity = max(1, $existing['CANTIDAD'] + $qty);
                            $update = $pdo->prepare('UPDATE CARRITO_COMPRAS SET CANTIDAD = ? WHERE ID_USUARIO = ? AND ID_PRODUCTO = ?');
                            $update->execute([$newQuantity, $user['id'], $productId]);
                        } else {
                            $insert = $pdo->prepare('INSERT INTO CARRITO_COMPRAS (ID_USUARIO, ID_PRODUCTO, CANTIDAD) VALUES (?, ?, ?)');
                            $insert->execute([$user['id'], $productId, $qty]);
                        }
                    }
                    $pdo->commit();
                    unset($_SESSION['cart']);
                } catch (Exception $e) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                }
            }
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Usuario o contraseña incorrectos. Por favor revisa tus datos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Tienda Virtual</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>
    <?php include __DIR__ . '/../assets/navbar.php'; ?>
    <main class="page page-login">
        <section class="login-panel">
            <div class="login-hero">
                <h1>Bienvenido de nuevo</h1>
                <p>Accede con tu cuenta para administrar o comprar en la tienda virtual.</p>
            </div>
            <form method="post" class="login-form" id="loginForm">
                <h2>Iniciar sesión</h2>
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <label>
                    Correo electrónico
                    <input type="email" name="email" required placeholder="ejemplo@correo.com">
                </label>
                <label>
                    Contraseña
                    <input type="password" name="password" required placeholder="Tu contraseña">
                </label>
                <button type="submit" class="btn-primary">Ingresar</button>
                <p class="login-note">Si no estás registrado, solicita acceso al administrador.</p>
            </form>
        </section>
    </main>
    <?php include __DIR__ . '/../assets/footer.php'; ?>
    <script src="../js/global.js"></script>
    <script src="../js/login.js"></script>
</body>
</html>
