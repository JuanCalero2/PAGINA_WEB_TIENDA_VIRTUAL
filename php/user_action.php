<?php
require_once __DIR__ . '/db_connect.php';
require_role('ADMIN');
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$role = strtoupper(trim($_POST['role'] ?? 'CLIENTE'));
if (!$pdo) {
    header('Location: user_manage.php');
    exit;
}
switch ($action) {
    case 'create':
        $passwordHash = $password !== '' ? hash('sha256', $password) : '';
        $stmt = $pdo->prepare('INSERT INTO USUARIOS (NOMBRE, EMAIL, PASSWORD, ROL) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $email, $passwordHash, $role]);
        break;
    case 'update':
        if ($id > 0) {
            if ($password !== '') {
                $passwordHash = hash('sha256', $password);
                $stmt = $pdo->prepare('UPDATE USUARIOS SET NOMBRE = ?, EMAIL = ?, PASSWORD = ?, ROL = ? WHERE ID_USUARIO = ?');
                $stmt->execute([$name, $email, $passwordHash, $role, $id]);
            } else {
                $stmt = $pdo->prepare('UPDATE USUARIOS SET NOMBRE = ?, EMAIL = ?, ROL = ? WHERE ID_USUARIO = ?');
                $stmt->execute([$name, $email, $role, $id]);
            }
        }
        break;
    case 'delete':
        if ($id > 0) {
            $stmt = $pdo->prepare('DELETE FROM USUARIOS WHERE ID_USUARIO = ?');
            $stmt->execute([$id]);
        }
        break;
}
header('Location: user_manage.php');
exit;
