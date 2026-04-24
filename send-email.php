<?php 
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

if (isset($_POST['akun_save'])) {

    $name    = $_POST['email_nama'];
    $email   = $_POST['email_mail'];
    $subject = $_POST['email_subject'];
    $message = $_POST['email_message'];

    $mail = new PHPMailer(true);

    try {
        // SMTP config
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'yourgmail@gmail.com';
        $mail->Password   = 'your_app_password'; // from Google
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender & receiver
        $mail->setFrom('yourgmail@gmail.com', 'Website Contact');
        $mail->addReplyTo($email, $name);
        $mail->addAddress('yourgmail@gmail.com', 'Your Name');

        // Email content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "
            <h3>New Contact Message</h3>
            <p><b>Name:</b> $name</p>
            <p><b>Email:</b> $email</p>
            <p><b>Message:</b><br>$message</p>
        ";

        $mail->send();
        echo "<script>alert('Message sent successfully!')</script>";

    } catch (Exception $e) {
        echo "Error: {$mail->ErrorInfo}";
    }
}
?>