<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$companyName = trim($_POST['company_name'] ?? '');
$contactName = trim($_POST['contact_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$requestType = trim($_POST['request_type'] ?? '');
$quantity = trim($_POST['quantity'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($companyName === '' || $contactName === '' || $email === '' || $phone === '' || $requestType === '' || $quantity === '' || $message === '') {
    $_SESSION['contact_error'] = 'Por favor completa todos los campos obligatorios antes de enviar.';
    header('Location: contacto.php');
    exit;
}

$_SESSION['contact_success'] = 'Gracias, tu mensaje ha sido enviado. Nos comunicaremos contigo pronto.';
header('Location: contacto.php');
exit;
