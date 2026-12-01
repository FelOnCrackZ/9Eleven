<?php

use PHPMailer\PHPMailer\PHPMailer;

/**
 * Envía el enlace de recuperación usando los datos SMTP locales.
 * Devuelve false si el correo no está configurado; nunca expone el error SMTP.
 */
function enviarCorreoRecuperacion(string $destinatario, string $enlace): bool
{
    global $configLocal;

    $configCorreo = $configLocal['mail'] ?? [];
    $remitente = trim((string) ($configCorreo['from_email'] ?? ''));

    if (
        !is_file(__DIR__ . '/../vendor/autoload.php')
        || empty($configCorreo['smtp_host'])
        || empty($configCorreo['smtp_username'])
        || empty($configCorreo['smtp_password'])
        || $remitente === ''
    ) {
        error_log('Recuperación de contraseña: falta configurar Composer o SMTP en config.local.php.');
        return false;
    }

    require_once __DIR__ . '/../vendor/autoload.php';

    try {
        $correo = new PHPMailer(true);
        $correo->isSMTP();
        $correo->Host = (string) $configCorreo['smtp_host'];
        $correo->Port = (int) ($configCorreo['smtp_port'] ?? 587);
        $correo->SMTPAuth = true;
        $correo->Username = (string) $configCorreo['smtp_username'];
        $correo->Password = (string) $configCorreo['smtp_password'];
        $correo->SMTPSecure = strtolower((string) ($configCorreo['smtp_encryption'] ?? 'tls'));
        $correo->CharSet = 'UTF-8';
        $correo->setFrom($remitente, (string) ($configCorreo['from_name'] ?? '9Eleven'));
        $correo->addAddress($destinatario);
        $correo->isHTML(true);
        $correo->Subject = 'Recuperación de contraseña - 9Eleven';
        $correo->Body = '<p>Recibimos una solicitud para restablecer la contraseña de tu cuenta.</p>'
            . '<p><a href="' . htmlspecialchars($enlace, ENT_QUOTES, 'UTF-8') . '">Restablecer contraseña</a></p>'
            . '<p>Si no solicitaste este cambio, puedes ignorar este mensaje.</p>';
        $correo->AltBody = "Restablece tu contraseña con este enlace:\n" . $enlace
            . "\nSi no solicitaste este cambio, puedes ignorar este mensaje.";
        $correo->send();

        return true;
    } catch (Throwable $error) {
        error_log('Recuperación de contraseña: no se pudo enviar el correo. ' . $error->getMessage());
        return false;
    }
}
