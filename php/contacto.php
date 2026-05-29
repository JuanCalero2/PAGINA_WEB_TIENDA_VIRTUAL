<?php
require_once __DIR__ . '/db_connect.php';
$contactSuccess = $_SESSION['contact_success'] ?? '';
$contactError = $_SESSION['contact_error'] ?? '';
unset($_SESSION['contact_success'], $_SESSION['contact_error']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - NCS Dotaciones Industriales</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/store.css">
</head>
<body>
    <?php include __DIR__ . '/../assets/navbar.php'; ?>
    <main class="page page-contact">
        <section class="contact-hero">
            <div>
                <small>Contacto</small>
                <h1>Hablemos de la imagen de tu empresa</h1>
                <p>Con NCS Dotaciones Industriales creamos propuestas ejecutivas que elevan la presencia de tu equipo y refuerzan la identidad corporativa.</p>
            </div>
        </section>

        <section class="contact-grid">
            <div class="contact-form-card">
                <?php if ($contactSuccess): ?>
                    <div class="alert alert-secondary"><?php echo htmlspecialchars($contactSuccess); ?></div>
                <?php endif; ?>
                <?php if ($contactError): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($contactError); ?></div>
                <?php endif; ?>
                <form action="contact_action.php" method="post" class="contact-form premium-contact-form">
                    <div class="form-row">
                        <label>
                            Nombre de la empresa
                            <input type="text" name="company_name" required>
                        </label>
                        <label>
                            Nombre de contacto
                            <input type="text" name="contact_name" required>
                        </label>
                    </div>
                    <div class="form-row">
                        <label>
                            Correo electrónico
                            <input type="email" name="email" required>
                        </label>
                        <label>
                            Teléfono
                            <input type="tel" name="phone" required>
                        </label>
                    </div>
                    <div class="form-row">
                        <label>
                            Tipo de dotación requerida
                            <select name="request_type" required>
                                <option value="">Selecciona una opción</option>
                                <option value="uniformes">Uniformes corporativos</option>
                                <option value="seguridad">Línea de seguridad</option>
                                <option value="industrial">Dotación industrial</option>
                                <option value="institucional">Dotación institucional</option>
                                <option value="otro">Otro servicio</option>
                            </select>
                        </label>
                        <label>
                            Cantidad estimada
                            <input type="number" name="quantity" min="1" required>
                        </label>
                    </div>
                    <label>
                        Mensaje
                        <textarea name="message" rows="6" required></textarea>
                    </label>
                    <button type="submit" class="btn-primary btn-large">Enviar solicitud</button>
                </form>
            </div>

            <aside class="contact-info-panel">
                <div class="contact-summary-card">
                    <span>Equipo corporativo</span>
                    <h2>Asesoría premium para dotaciones ejecutivas</h2>
                    <p>Obtén una propuesta detallada con cumplimiento, calidad textil y entrega estratégica para tu empresa.</p>
                </div>
                <div class="contact-details-card">
                    <h3>Contacto</h3>
                    <div class="contact-detail">
                        <strong>Ubicación</strong>
                        <p>Calle 64 A # 5-94 Br Brisas del Guabito - Cali, Valle del Cauca, Colombia</p>
                    </div>
                    <div class="contact-detail">
                        <strong>Teléfono</strong>
                        <p>+57 300 000 0000</p>
                    </div>
                    <div class="contact-detail">
                        <strong>Correo</strong>
                        <p>cotizador.dotaciones@quest.co.com</p>
                    </div>
                    <div class="contact-detail">
                        <strong>Horario</strong>
                        <p>Lunes a viernes, 8:00am - 5:30pm</p>
                    </div>
                </div>
                <div class="contact-cta-card">
                    <h3>Solicita una asesoría personalizada</h3>
                    <p>Un asesor corporativo te apoyará desde la selección de tejidos hasta la entrega final.</p>
                    <a href="contacto.php" class="btn-primary btn-large">Solicitar asesoría</a>
                </div>
            </aside>
        </section>

        <section class="contact-map-section">
            <div class="contact-map-panel">
                <iframe 
            src="https://www.google.com/maps?q=Cl.+64a+%235-94,+Cali,+Valle+del+Cauca&output=embed"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/../assets/footer.php'; ?>
</body>
</html>
