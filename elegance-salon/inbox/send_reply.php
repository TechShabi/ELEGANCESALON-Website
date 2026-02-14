<?php  
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/mailer.php");


if(isset($_POST['send'])) {
    
    $email = $_POST['email'];
    $reply = $_POST['reply'];

    $to = $email;
    $subject = "Reply from Elegance Salon";
    $htmlMessage = '
    <div style="font-family: Arial, sans-serif; text-align: center; padding: 30px; background-color: #f9f9f9;">
        <p style="color: #555; font-size: 16px; line-height: 1.5;">'
            . $reply .
        '</p>
    </div>
    ';

    if(sendEmail($to, $subject, $htmlMessage)){
        $_SESSION['success'] = "Reply sent successfully";       
    } else {
        $_SESSION['error'] = "Reply sending failed";
    }

    header("Location: reply.php");
    exit;
    
}

?>