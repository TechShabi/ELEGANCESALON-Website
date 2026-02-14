<?php 
include_once("../config/config.php");

if(isset($_POST["verify"])) {

    // Array milay ga
    $codeArray = $_POST["code"];
    
    // Array → String
    $code = implode('', $codeArray);
    
    // Safety
    $entered = trim($code);

    if($entered != $_SESSION['reset_code']) {
        $_SESSION['error'] = "Invalid code";
        header("Location: send_code.php");
        exit;
    }

    header("Location: reset_password.php");
    exit;
}

?>