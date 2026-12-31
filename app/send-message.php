<?php
// Defino la cabecera UTF-8 y uso mb_convert_case para respetar caracteres especiales en el mensaje
header('Content-Type: text/html; charset=utf-8');
include '../constants/settings.php';

$myfname = mb_convert_case(trim($_POST['fullname']), MB_CASE_TITLE, 'UTF-8');
$myemail = trim($_POST['email']);
$mymessage = trim($_POST['message']);

require '../mail/PHPMailerAutoload.php';

$mail = new PHPMailer;
$mail->CharSet = 'UTF-8';


$mail->isSMTP();                                      
$mail->Host = $smtp_host;
$mail->SMTPAuth = true;                           
$mail->Username = $smtp_user;               
$mail->Password = $smtp_pass;                       
$mail->SMTPSecure = 'tls';                   
$mail->Port = 587;   

$mail->setFrom($myemail, $myfname);
$mail->addAddress($contact_mail);           
  
$mail->isHTML(true);

$mail->Subject = 'Contact';
$mail->Body    = $mymessage;
$mail->AltBody = $mymessage;

if(!$mail->send()) {
header("location:../contact.php?r=2974");
} else {
header("location:../contact.php?r=5634");
}

?>