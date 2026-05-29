<?php
require_once __DIR__ . '/db_connect.php';
require_role('ADMIN');
$users = [];
if ($pdo) {
    try {
        $stmt = $pdo->query('SELECT ID_USUARIO AS id, NOMBRE AS name, EMAIL AS email, ROL AS role, FECHA_REGISTRO AS created_at FROM USUARIOS WHERE ROL = "CLIENTE" ORDER BY FECHA_REGISTRO DESC LIMIT 50');
        $users = $stmt->fetchAll();
    } catch (Exception $e) {
        $users = [];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes registrados - Administrador</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <?php include __DIR__ . '/../assets/navbar.php'; ?>
    <main class="page page-dashboard">
        <section class="dashboard-header">
            <div>
                <span class="eyebrow">Administración</span>
                <h1>Clientes registrados</h1>
                <p>Revisa la lista de usuarios con rol cliente y sus datos principales.</p>
            </div>
        </section>
        <section class="section-panel">
            <div class="section-header">
                <h2>Usuarios</h2>
            </div>
            <?php if (!empty($users)): ?>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Registro</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user['role']); ?></td>
                                    <td><?php echo htmlspecialchars($user['created_at'] ?? 'N/A'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-secondary">No se encontraron clientes registrados o la base de datos no está configurada.</div>
            <?php endif; ?>
        </section>
    </main>
    <?php include __DIR__ . '/../assets/footer.php'; ?>
    <script src="../js/global.js"></script>
</body>
</html>
