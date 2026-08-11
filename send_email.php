<?php

require_once "Mail.php"; // PEAR Mail package
require_once ('Mail/mime.php'); // PEAR Mail_Mime packge

// SMTP credentials live in email-config.php, which is gitignored and never
// committed. Copy email-config.sample.php to email-config.php and fill in
// your real mailbox username/password (this file must exist on the server
// alongside send_email.php for the contact form to work).
require_once __DIR__ . '/email-config.php';

 if ($_POST['submit']){
 
 // Get and validate form data
 $name = trim($_POST['name']); // form field
 $email = trim($_POST['email']); // form field
 $message = trim($_POST['message']); // form field
 
 // Basic validation
 if (empty($name) || empty($email) || empty($message)) {
     echo("<p>Error: All fields are required.</p>");
     exit;
 }
 
 if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
     echo("<p>Error: Please enter a valid email address.</p>");
     exit;
 }



 $from = "info@nandatech.com.ng"; //enter your email address
 $to = "tim@timchang-wuyep.nandatech.com.ng"; //enter the email address of the contact your sending to
 $subject = "Contact Form"; // subject of your email

$headers = array ('From' => $from,'To' => $to, 'Subject' => $subject);

$text = ''; // text versions of email.
$html = "<html><body>Name: $name <br> Email: $email <br>Message: $message <br></body></html>"; // html versions of email.

$crlf = "\n";

$mime = new Mail_mime($crlf);
$mime->setTXTBody($text);
$mime->setHTMLBody($html);

//do not ever try to call these lines in reverse order
$body = $mime->get();
$headers = $mime->headers($headers);

 $host = "localhost"; // all scripts must use localhost
 $username = SMTP_USERNAME; // your email address (same as webmail username), defined in email-config.php
 $password = SMTP_PASSWORD; // your password (same as webmail password), defined in email-config.php

$smtp = Mail::factory('smtp', array ('host' => $host, 'auth' => true,
'username' => $username,'password' => $password));

$mail = $smtp->send($to, $headers, $body);

if (PEAR::isError($mail)) {
echo("<p>" . $mail->getMessage() . "</p>");
}
else {
echo("<p>Message successfully sent!</p>");
// header("Location: http://www.example.com/");
}
  }
?>
 
