<?php
require_once __DIR__ . '/db_connect.php';
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
$quantity = max(1, (int)($_POST['quantity'] ?? 1));
$redirect = $_SERVER['HTTP_REFERER'] ?? 'store.php';
$userId = $_SESSION['user']['id'] ?? null;
$useDbCart = $userId !== null && $pdo;

if ($useDbCart) {
    switch ($action) {
        case 'add':
            if ($id > 0) {
                $stmt = $pdo->prepare('SELECT CANTIDAD FROM CARRITO_COMPRAS WHERE ID_USUARIO = ? AND ID_PRODUCTO = ? LIMIT 1');
                $stmt->execute([$userId, $id]);
                $existing = $stmt->fetch();
                if ($existing) {
                    $newQuantity = max(1, $existing['CANTIDAD'] + $quantity);
                    $stmt = $pdo->prepare('UPDATE CARRITO_COMPRAS SET CANTIDAD = ? WHERE ID_USUARIO = ? AND ID_PRODUCTO = ?');
                    $stmt->execute([$newQuantity, $userId, $id]);
                } else {
                    $stmt = $pdo->prepare('INSERT INTO CARRITO_COMPRAS (ID_USUARIO, ID_PRODUCTO, CANTIDAD) VALUES (?, ?, ?)');
                    $stmt->execute([$userId, $id, $quantity]);
                }
            }
            break;
        case 'remove':
            if ($id > 0) {
                $stmt = $pdo->prepare('DELETE FROM CARRITO_COMPRAS WHERE ID_USUARIO = ? AND ID_PRODUCTO = ?');
                $stmt->execute([$userId, $id]);
            }
            break;
        case 'update':
            if ($id > 0) {
                if ($quantity > 0) {
                    $stmt = $pdo->prepare('UPDATE CARRITO_COMPRAS SET CANTIDAD = ? WHERE ID_USUARIO = ? AND ID_PRODUCTO = ?');
                    $stmt->execute([$quantity, $userId, $id]);
                } else {
                    $stmt = $pdo->prepare('DELETE FROM CARRITO_COMPRAS WHERE ID_USUARIO = ? AND ID_PRODUCTO = ?');
                    $stmt->execute([$userId, $id]);
                }
            }
            break;
        case 'clear':
            $stmt = $pdo->prepare('DELETE FROM CARRITO_COMPRAS WHERE ID_USUARIO = ?');
            $stmt->execute([$userId]);
            break;
    }
} else {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    switch ($action) {
        case 'add':
            if ($id > 0) {
                if (isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id] += $quantity;
                } else {
                    $_SESSION['cart'][$id] = $quantity;
                }
            }
            break;
        case 'remove':
            if ($id > 0 && isset($_SESSION['cart'][$id])) {
                unset($_SESSION['cart'][$id]);
            }
            break;
        case 'update':
            if ($id > 0) {
                if ($quantity > 0) {
                    $_SESSION['cart'][$id] = $quantity;
                } else {
                    unset($_SESSION['cart'][$id]);
                }
            }
            break;
        case 'clear':
            $_SESSION['cart'] = [];
            break;
    }
}
header('Location: ' . $redirect);
exit;
