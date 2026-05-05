<?php
// Error reporting and includes
error_reporting(E_ALL ^ E_NOTICE);

include_once 'api/assets/libs/class.database.php';
include_once 'api/assets/libs/class.session.php';
include_once 'api/assets/libs/functions.php';
include_once 'api/assets/libs/tables.config.php';
include_once 'api/assets/libs/class.commen.php';

session_start();

$session = new Session();

global $database, $db;
$contact_name = $_POST['name'];
$contact_Phone_number = $_POST['phone'];
$contact_Email = $_POST['email'];
$contact_Message = $_POST['message'];
$page = $_POST['page'];
$page_name = basename($page);
if (empty($contact_name) || empty($contact_Phone_number) || empty($contact_Email) || empty($contact_Message)) {
    $_SESSION['error'] = "All fields are Required.";
    header('Location:' . $page_name . '?error=1');
    exit;
}

$sql_insert = "INSERT INTO `" . TBL_CONTACT . "` (`name`, `phoneNumber`, `email`, `message`) 
               VALUES ('$contact_name', '$contact_Phone_number', '$contact_Email', '$contact_Message')";


$result_insert = $database->query($sql_insert);

if ($result_insert) {
    // $_SESSION['success'] = "Your message has been sent successfully!";
    header('Location:' . $page_name . '?success=1');
    // header('Location:' . $page);
    exit;
} else {
    // $_SESSION['error'] = "Failed to send your message. Please try again.";
    header('Location:' . $page_name . '?error=1');
    // header('Location:' . $page);
    exit;
}
