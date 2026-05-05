<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once 'api/assets/libs/db.config.php';

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$test_email = 'elamathiraj2001@gmail.com';

if (isset($_POST['send_test'])) {
    $smtp_host = defined('SMTP_HOST') ? SMTP_HOST : '';
    $smtp_user = defined('SMTP_USER') ? SMTP_USER : '';
    $smtp_pass = defined('SMTP_PASS') ? SMTP_PASS : '';
    $smtp_port = defined('SMTP_PORT') ? (int)SMTP_PORT : 465;

    echo "<h2>Testing SMTP Connection...</h2>";
    echo "<ul>";
    echo "<li>Host: $smtp_host</li>";
    echo "<li>Port: $smtp_port</li>";
    echo "<li>User: $smtp_user</li>";
    echo "</ul>";

    $mail = new PHPMailer(true);
    $debug_output = '';

    try {
        $mail->isSMTP();
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        $mail->Debugoutput = function($str, $level) use (&$debug_output) {
            $debug_output .= $str . "\n";
        };

        $mail->Host = $smtp_host;
        $mail->SMTPAuth = true;
        $mail->Username = $smtp_user;
        $mail->Password = $smtp_pass;
        $mail->Port = $smtp_port;
        
        if ($smtp_port === 465) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } else {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        }

        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        $mail->setFrom($smtp_user, 'Lycoming Test');
        $mail->addAddress($test_email);
        $mail->Subject = 'Server SMTP Test - ' . date('Y-m-d H:i:s');
        $mail->Body = 'This is a test email to verify SMTP configuration on the server.';

        if ($mail->send()) {
            echo "<h3 style='color:green;'>SUCCESS: Test email sent to $test_email!</h3>";
        }
    } catch (Exception $e) {
        echo "<h3 style='color:red;'>FAILURE: Could not send test email.</h3>";
        echo "<p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    }

    echo "<h3>SMTP Debug Output:</h3>";
    echo "<pre style='background:#f4f4f4; padding:15px; border:1px solid #ccc; white-space: pre-wrap;'>" . htmlspecialchars($debug_output) . "</pre>";
    echo "<hr>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SMTP Test Script</title>
</head>
<body>
    <h1>Lycoming SMTP Test</h1>
    <p>Target Email: <strong><?php echo $test_email; ?></strong></p>
    <form method="post">
        <button type="submit" name="send_test" style="padding:10px 20px; background:#6a3de8; color:#fff; border:none; border-radius:5px; cursor:pointer;">
            Send Test Mail
        </button>
    </form>
</body>
</html>
