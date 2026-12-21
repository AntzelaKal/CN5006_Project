<?php

session_start();
include 'db.php';

$error="";

if ($_SERVER['REQUEST_METHOD']==='POST'){ 
$email= trim($_POST['email']);
$password=$_POST['password'];
    if ($email==="" || $password==="" ){
        $error="Συμπληρωστε email ή/και κωδικό";
    }


else {
    $stmt= $conn->prepare ("SELECT user_id, username, password_hash,role_id FROM users WHERE email=?");//sql injection
    $stmt-> bind_param("s",$email);
    $stmt->execute();
    $result=$stmt->get_result();
    $user=$result->fetch_assoc();
    if ($user && password_verify($password,$user['password_hash'])){
        $_SESSION['user_id']=$user['user_id'];
        $_SESSION['username']=$user['username'];
        $_SESSION['role_id']=$user['role_id'];
        header("Location:dashboard.php");
        exit;
    }
        else {$error="Λαθος e-mail ή κωδικός";
        }

}
}
?>
<!DOCTYPE html>
<html lang ="el">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title> Συνδεση στο BookRoom</title>
        <link rel="stylesheet" href=css/style.css>
        <script src="js/validation.js"></script>
    </head>
    <body>
        <div class="box">
            <h2>Σύνδεση χρήστη </h2>
            <?php 
            if(isset($_GET['registered'])){
                echo '<p class="success"> Η εγγραφή ολοκληρώθηε. Συνδεθείτε</p>';
            }
            ?>
            <?php
            if ($error!="") { echo '<p class="error">'.$error.'</p>';
            }
            ?>
            <form method="POST" action="login.php" onsubmit="return  validateLogin() "novalidate>
                <label for ="email"> E-mail </label>    
                <input type="email" id="email" name="email">
                <label for= "password"> Password </label>    
                <input type="password" id="password" name="password">
                <button type="submit" > Συνδεση </button>
            </form>
            <p>Δεν εχετε λογαριασμό; <a href="register.php"> Εγγραφή </a> </p>
            <p><a href="index.html"> Αρχική σελίδα </a> </p>
        </div>
    </body>
</html>