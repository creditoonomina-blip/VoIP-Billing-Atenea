<?php

function sendVoucher($to,$da,$daNome,$subject,$message,$aStringa){
require_once('class.phpmailer.php');
require_once('Costanti/costanti.php');

$mail = new PHPMailer(); // create a new object

$mail->IsSMTP();                                      // set mailer to use SMTP
$mail->SMTPAuth = true;     // turn on SMTP authentication
//$mail->SMTPSecure = "ssl";
$mail->Host = hostMail;  // specify main and backup server
//$mail->Port = 465;
$mail->Port = 25;

$mail->Username = $da;
$mail->Password = passwordMail;

$mail->From = $da;
$mail->FromName = $daNome;
$mail->AddAddress($to);

$mail->WordWrap = 50;                                 // set word wrap to 50 characters
$mail->IsHTML(true);                                  // set email format to HTML

$mail->Subject = $subject;
$mail->Body    = $message;
$mail->AltBody = "This is the body in plain text for non-HTML mail clients";


if (count($aStringa) > 0)
for ($i=0;$i<count($aStringa);$i++){
	$mail->AddAttachment("pdfGenerati/".$aStringa[$i]);

}
if(!$mail->Send())
{	print_r($mail);
   echo "Message could not be sent. <p>";
   echo "Mailer Error: " . $mail->ErrorInfo;
   exit;
}

echo "Il messaggio &egrave; stato spedito, controllare nella propria mail l'allegato";
}





function sendMail($to,$da,$daNome,$subject,$message,$aStringa){
require_once('class.phpmailer.php');
require_once('Costanti/costanti.php');

$mail = new PHPMailer(); // create a new object

$mail->IsSMTP();                                      // set mailer to use SMTP
$mail->SMTPAuth = true;     // turn on SMTP authentication
//$mail->SMTPSecure = "ssl";
$mail->Host = hostMail;  // specify main and backup server
//$mail->Port = 465;
$mail->Port = 25;

$mail->Username = $da;
$mail->Password = passwordMail;

$mail->From = $da;
$mail->FromName = $daNome;
$mail->AddAddress($to);

$mail->WordWrap = 50;                                 // set word wrap to 50 characters
$mail->IsHTML(true);                                  // set email format to HTML

$mail->Subject = $subject;
$mail->Body    = $message;
$mail->AltBody = "This is the body in plain text for non-HTML mail clients";


if (count($aStringa) > 0)
for ($i=0;$i<count($aStringa);$i++){
	$mail->AddAttachment("qr/".$aStringa[$i]);

}
if(!$mail->Send())
{	print_r($mail);
   echo "Message could not be sent. <p>";
   echo "Mailer Error: " . $mail->ErrorInfo;
   exit;
}

echo "Il messaggio &egrave; stato spedito, controllare nella propria mail l'allegato";
}
?>