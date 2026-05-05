<?php

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization,X-Requested-With');

$data = json_decode(file_get_contents("php://input"));

//$obj = json_decode($json);

error_reporting (E_ALL ^ E_NOTICE);
include_once 'assets/libs/class.database.php';
include_once 'assets/libs/class.session.php';
include_once 'assets/libs/functions.php';
include_once 'assets/libs/tables.config.php';
session_start();
$session= new Session();
$name = $data->subject;
$address = $data->address;
$mob_no = $data->mob_no;
$email = $data->email;


  global $database, $db;
if(!empty($name))
{
$sql="INSERT INTO `tbl_mail_replay` (`subject`) VALUES ('".$name."')";

// Create Category
if($result=$database->query($sql)) {
echo json_encode(
array('message' => 'Branch Created','result'=>true,'sql'=>$sql)
);
} else {
echo json_encode(
array('message' => 'Branch Not Created','sql'=>$sql)
);
}
}
?>
