<?php
require_once __DIR__ . '/db_connect.php';
require_login();
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = isset($_POST['price']) ? (float)$_POST['price'] : 0.0;
$stock = isset($_POST['stock']) ? (int)$_POST['stock'] : 0;
$image = trim($_POST['image'] ?? '');
$category = trim($_POST['category'] ?? '');
$size = trim($_POST['size'] ?? '');
$colorCode = trim($_POST['color_code'] ?? '');
$gender = trim($_POST['gender'] ?? 'Unisex');
$referenceCode = trim($_POST['reference_code'] ?? '');
$providerId = isset($_POST['provider_id']) && $_POST['provider_id'] !== '' ? (int)$_POST['provider_id'] : null;
$showSizes = isset($_POST['show_sizes']) ? 1 : 0;
$image2 = trim($_POST['image_2'] ?? '');
$image3 = trim($_POST['image_3'] ?? '');
$image4 = trim($_POST['image_4'] ?? '');
$hasShowSizes = db_has_column($pdo, 'PRODUCTOS', 'MUESTRA_TALLAS');
$hasExtraImages = db_has_column($pdo, 'PRODUCTOS', 'IMAGEN_2');
$hasColorCode = db_has_column($pdo, 'PRODUCTOS', 'COLOR_CODIGO');
if (!$pdo) {
    header('Location: product_manage.php');
    exit;
}
switch ($action) {
    case 'create':
        $fields = ['NOMBRE', 'REFERENCIA', 'DESCRIPCION', 'PRECIO', 'STOCK', 'IMAGEN', 'CATEGORIA', 'TALLA', 'GENERO', 'ID_PROVEEDOR'];
        $placeholders = array_fill(0, count($fields), '?');
        $values = [$name, $referenceCode, $description, $price, $stock, $image, $category, $size, $gender, $providerId];
        if ($hasShowSizes) {
            $fields[] = 'MUESTRA_TALLAS';
            $placeholders[] = '?';
            $values[] = $showSizes;
        }
        if ($hasExtraImages) {
            $fields[] = 'IMAGEN_2';
            $fields[] = 'IMAGEN_3';
            $fields[] = 'IMAGEN_4';
            $placeholders = array_merge($placeholders, ['?', '?', '?']);
            $values[] = $image2;
            $values[] = $image3;
            $values[] = $image4;
        }
        if ($hasColorCode) {
            $fields[] = 'COLOR_CODIGO';
            $placeholders[] = '?';
            $values[] = $colorCode;
        }
        if (!empty($referenceCode)) {
            $stmtCheck = $pdo->prepare('SELECT ID_PRODUCTO FROM PRODUCTOS WHERE REFERENCIA = ?');
            $stmtCheck->execute([$referenceCode]);
            if ($stmtCheck->fetch()) {
                $_SESSION['product_error'] = 'La referencia ya está en uso. Elige otra referencia.';
                header('Location: product_manage.php');
                exit;
            }
        }
        $stmt = $pdo->prepare('INSERT INTO PRODUCTOS (' . implode(', ', $fields) . ') VALUES (' . implode(', ', $placeholders) . ')');
        $stmt->execute($values);
        $productId = (int)$pdo->lastInsertId();
        syncProductInventory($pdo, $productId, $size);
        break;
    case 'update':
        if ($id > 0) {
            $fields = ['NOMBRE = ?', 'REFERENCIA = ?', 'DESCRIPCION = ?', 'PRECIO = ?', 'STOCK = ?', 'IMAGEN = ?', 'CATEGORIA = ?', 'TALLA = ?', 'GENERO = ?', 'ID_PROVEEDOR = ?'];
            $values = [$name, $referenceCode, $description, $price, $stock, $image, $category, $size, $gender, $providerId];
            if ($hasShowSizes) {
                $fields[] = 'MUESTRA_TALLAS = ?';
                $values[] = $showSizes;
            }
            if (!empty($referenceCode)) {
                $stmtCheck = $pdo->prepare('SELECT ID_PRODUCTO FROM PRODUCTOS WHERE REFERENCIA = ? AND ID_PRODUCTO <> ?');
                $stmtCheck->execute([$referenceCode, $id]);
                if ($stmtCheck->fetch()) {
                    $_SESSION['product_error'] = 'La referencia ya está en uso en otro producto. Elige otra referencia.';
                    header('Location: product_manage.php?id=' . $id);
                    exit;
                }
            }
            if ($hasColorCode) {
                $fields[] = 'COLOR_CODIGO = ?';
                $values[] = $colorCode;
            }
            if ($hasExtraImages) {
                $fields[] = 'IMAGEN_2 = ?';
                $fields[] = 'IMAGEN_3 = ?';
                $fields[] = 'IMAGEN_4 = ?';
                $values[] = $image2;
                $values[] = $image3;
                $values[] = $image4;
            }
            $values[] = $id;
            $stmt = $pdo->prepare('UPDATE PRODUCTOS SET ' . implode(', ', $fields) . ' WHERE ID_PRODUCTO = ?');
            $stmt->execute($values);
            syncProductInventory($pdo, $id, $size);
        }
        break;
    case 'delete':
        if ($id > 0) {
            $stmt = $pdo->prepare('DELETE FROM PRODUCTOS WHERE ID_PRODUCTO = ?');
            $stmt->execute([$id]);
        }
        break;
}

function parseSizeInventory(string $sizeData): array
{
    $items = array_filter(array_map('trim', explode(',', $sizeData)));
    $result = [];
    foreach ($items as $item) {
        if ($item === '') {
            continue;
        }
        if (strpos($item, ':') !== false) {
            [$label, $qty] = array_map('trim', explode(':', $item, 2));
            $result[$label] = is_numeric($qty) ? (int)$qty : null;
        } else {
            $result[$item] = null;
        }
    }
    return $result;
}

function syncProductInventory(PDO $pdo, int $productId, string $sizeData): void
{
    if (!db_table_exists($pdo, 'INVENTARIO')) {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS `INVENTARIO` (
                `ID_INVENTARIO` INT AUTO_INCREMENT PRIMARY KEY,
                `ID_PRODUCTO` INT NOT NULL,
                `TALLA` VARCHAR(50) DEFAULT NULL,
                `CANTIDAD` INT DEFAULT NULL,
                `ULTIMA_ACTUALIZACION` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (`ID_PRODUCTO`) REFERENCES `PRODUCTOS`(`ID_PRODUCTO`) ON DELETE CASCADE ON UPDATE CASCADE
            ) ENGINE=InnoDB'
        );
    }
    db_maybe_add_column($pdo, 'INVENTARIO', 'TALLA', 'VARCHAR(50) DEFAULT NULL');
    db_maybe_add_column($pdo, 'INVENTARIO', 'CANTIDAD', 'INT DEFAULT NULL');

    $rows = parseSizeInventory($sizeData);
    $stmtDelete = $pdo->prepare('DELETE FROM INVENTARIO WHERE ID_PRODUCTO = ?');
    $stmtDelete->execute([$productId]);
    if (empty($rows)) {
        return;
    }
    $stmtInsert = $pdo->prepare('INSERT INTO INVENTARIO (ID_PRODUCTO, TALLA, CANTIDAD) VALUES (?, ?, ?)');
    foreach ($rows as $label => $quantity) {
        $stmtInsert->execute([$productId, $label, $quantity]);
    }
}

header('Location: product_manage.php');
exit;
