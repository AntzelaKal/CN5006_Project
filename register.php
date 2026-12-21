<?php

include 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role_id = $_POST['role_id'];
    $code = trim($_POST['code']);


    if ($username === "" || $email === "" || $password === "" || $code === ""){
        $error = "Συμπληρώστε όλα τα πεδία."; 
    } elseif (strlen($username) < 5) {
        $error = "Το username πρέπει να έχει τουλάχιστον 5 χαρακτήρες.";
    } elseif (mb_strlen($username, 'UTF-8') > 50) {
        $error = "Το username πρέπει να έχει έως 50 χαρακτήρες.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Το e-mail δεν είναι έγκυρο";
    } elseif (strlen($password) < 6) {
        $error = "Ο κωδικός πρέπει να έχει τουλάχιστον 6 χαρακτήρες";
    } elseif ($role_id != 1 && $role_id !=2) {
        $error = "Επιλέξτε ρόλο.";
    } elseif ($role_id == 1 && $code != "MEMB2026") {
        $error = "Λάθος κωδικός για εγγραφή μέλους.";
    } elseif ($role_id == 2 && $code != "LIBR2026") {
        $error = "Λάθος κωδικός για εγγραφή βιβλιοθηκονόμου.";
    }

    if ($error == "") {
        $stmt = $conn ->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt ->bind_param("s", $email); 
        $stmt ->execute(); 
        $result = $stmt ->get_result(); 
        if ($result ->num_rows > 0) { 
            $error = "Υπάρχει ήδη λογαριασμός με αυτό το e-mail.";
        }
    }

    if ($error == "") {
        $stmt = $conn ->prepare("SELECT user_id FROM users WHERE username = ?");
        $stmt ->bind_param("s", $username); 
        $stmt ->execute(); 
        $result = $stmt ->get_result(); 
        if ($result ->num_rows > 0) { 
            $error = "Υπάρχει ήδη λογαριασμός με αυτό το username.";
        }
    }

    if ($error == "") {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $username, $email, $hash, $role_id);
        $stmt->execute();
        
        header("Location: login.php?registered=1"); 
        exit; 
    }
}
?>

<!DOCTYPE html>
<html lang= "el">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content= "width=device-width, initial-scale=1.0">
        <title> Εγγραφή στο BookRoom</title>
        <link rel="stylesheet" href="css/style.css">
        <script src="js/validation.js"></script>
</head>
<body>
    <div class="box">
        <h2>Εγγραφή νέου χρήστη</h2>
        <?php if ($error !="") {echo '<p class="error">'.$error. '</p>';}?>

        <form method = "POST" action="register.php" onsubmit="return validateRegister()" novalidate>

        <label for="username">Username(τουλάχιστον 5 χαρακτήρες)</label>
        <input type="text" id="username" name="username">

        <label for="email">E-mail</label>
        <input type="text" id="email" name="email">

        <label for="password">Password (τουλάχιστον 6 χαρακτήρες)</label>
        <input type="password" id="password" name="password">

        <label for="role_id">Ρόλος</label>
        <select id="role_id" name="role_id">
            <option value="">--Επιλέξτε--</option>
            <option value="1">Μέλος</option>
            <option value="2">Βιβλιοθηκονόμος</option>
        </select>

        <label for="code">Κωδικός Εγγραφής</label>
        <input type="text" id="code" name="code">
        <button type="submit">Εγγραφή</button>

        </form>

        <p>Έχετε ήδη λογαριασμό;
        <a href="login.php">Σύνδεση</a> </p>
        <p> <a href="index.html">Αρχική σελίδα </a></p>
    </div>
</body>
</html>








