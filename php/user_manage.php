<?php
require_once __DIR__ . '/db_connect.php';
require_role('ADMIN');
$userId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = null;
$users = [];
if ($pdo) {
    try {
        $stmt = $pdo->query('SELECT ID_USUARIO AS id, NOMBRE AS name, EMAIL AS email, ROL AS role, FECHA_REGISTRO AS created_at FROM USUARIOS ORDER BY FECHA_REGISTRO DESC');
        $users = $stmt->fetchAll();
        if ($userId > 0) {
            $stmt = $pdo->prepare('SELECT ID_USUARIO AS id, NOMBRE AS name, EMAIL AS email, ROL AS role FROM USUARIOS WHERE ID_USUARIO = ? LIMIT 1');
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
        }
    } catch (Exception $e) {
        $users = [];
        $user = null;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de usuarios - Tienda Virtual</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/manage.css">
</head>
<body>
    <?php include __DIR__ . '/../assets/navbar.php'; ?>
    <main class="page page-manage">
        <section class="manage-header">
            <div>
                <span class="eyebrow">Administrar usuarios</span>
                <h1><?php echo $user ? 'Editar usuario' : 'Crear usuario'; ?></h1>
                <p>Agrega nuevos clientes o modifica los datos de los usuarios existentes.</p>
            </div>
        </section>
        <section class="manage-grid">
            <aside class="manage-form">
                <form action="user_action.php" method="post">
                    <input type="hidden" name="action" value="<?php echo $user ? 'update' : 'create'; ?>">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id'] ?? 0); ?>">
                    <label>
                        Nombre completo
                        <input type="text" name="name" required value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>">
                    </label>
                    <label>
                        Correo electrónico
                        <input type="email" name="email" required value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>">
                    </label>
                    <label>
                        Contraseña
                        <input type="password" name="password" <?php echo $user ? '' : 'required'; ?> placeholder="<?php echo $user ? 'Dejar vacío para no cambiar' : 'Contraseña'; ?>">
                    </label>
                    <label>
                        Rol
                        <select name="role" required>
                            <option value="ADMIN" <?php echo isset($user['role']) && $user['role'] === 'ADMIN' ? 'selected' : ''; ?>>Administrador</option>
                            <option value="CLIENTE" <?php echo isset($user['role']) && $user['role'] === 'CLIENTE' ? 'selected' : ''; ?>>Cliente</option>
                        </select>
                    </label>
                    <button class="btn-primary" type="submit"><?php echo $user ? 'Actualizar usuario' : 'Crear usuario'; ?></button>
                    <?php if ($user): ?>
                        <a class="btn-secondary btn-delete" href="user_action.php?action=delete&id=<?php echo htmlspecialchars($user['id']); ?>">Eliminar usuario</a>
                        <a class="btn-secondary" href="user_manage.php">Cancelar edición</a>
                    <?php endif; ?>
                </form>
            </aside>
            <section class="manage-table">
                <div class="section-header">
                    <h2>Usuarios registrados</h2>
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
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['id']); ?></td>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td><?php echo htmlspecialchars($item['email']); ?></td>
                                        <td><?php echo htmlspecialchars($item['role']); ?></td>
                                        <td><?php echo htmlspecialchars($item['created_at']); ?></td>
                                        <td>
                                            <a class="link-action" href="user_manage.php?id=<?php echo htmlspecialchars($item['id']); ?>">Editar</a>
                                            <a class="link-action link-delete" href="user_action.php?action=delete&id=<?php echo htmlspecialchars($item['id']); ?>">Eliminar</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No hay usuarios registrados todavía.</p>
                <?php endif; ?>
            </section>
        </section>
    </main>
    <?php include __DIR__ . '/../assets/footer.php'; ?>
</body>
</html>
