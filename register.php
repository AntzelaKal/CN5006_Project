<?php
//Συνδεση με τη βαση δεδομενων 
include 'db.php';

// εδω θα κρατησουμε το μνμ λαθους (αν υπαρξει)
$error = "";

// ο κωδικας τρεχει μονο οταν πατηθει το κουμπι "εγγραφη" της φορμας
//δλδ καλειται η μεθοδος POST 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // παιρνουμε τις τιμες της φορμας (trim= σβηνει τα κενα στην αρχη/τελος)
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role_id = $_POST['role_id'];
    $code = trim($_POST['code']);

    //ελεγχος των στοιχειων στον server (PHP)
    if ($username === "" || $email === "" || $password === "" || $code === ""){
        $error = "Συμπληρώστε όλα τα πεδία."; 
    } elseif (strlen($username) < 5) {
        $error = "Το username πρέπει να έχει τουλάχιστον 5 χαρακτήρες.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Το e-mail δεν είναι έγκυρο";
    } elseif (strlen($password) < 6) {
        $error = "Ο κωδικός πρέπει να έχει τουλάχιστον 6 χαρακτήρες";
    } elseif ($role_id != 1 && $role_id !=2) {
        $error = "Επιλέξτε ρόλο.";
    } elseif ($role_id == 1 && $code != "STUD2026") {
        $error = "Λάθος κωδικός για εγγραφή φοιτητή.";
    } elseif ($role_id == 2 && $code != "TECH2026") {
        $error = "Λάθος κωδικός για εγγραφή τεχνικού.";
    }

    //Αν δεν βρεθηκε λαθος καταχωρησης, ελεγχουμε αν το email, υπαρχει στη βαση.
    if ($error == "") {
        $stmt = $conn ->prepare("SELECT id FROM users WHERE email = ?");
        //$stmt = μεταβλητη, $conn ειναι η μεταβλητη που κανει τη συνδεση στο db.php
        // ->prepare, φτιαχνει ενα SQL ερωτημα (αυτο στην παρενθηση)
        //το ? σημαινει οτι την τιμη θα την ορισουμε μετα, ΔΕΝ βαζουμε το $email απευθειας στην SQL
        $stmt ->bind_param("s", $email); //βαλε στη θεση του ? το $email. To s σημαινει string
        $stmt ->execute(); //εκτελεσε το ερωτημα στη βαση δεδομενων 
        $result = $stmt ->get_result(); //Η συναρτηση get_resutlt παιρνει τα αποτελεσματα (τις γραμμες που βρεθηκαν) 
        if ($result ->num_rows > 0) { //ποσες γραμμες βρεθηκαν. Αν >0 τοτε το email υπαρχει ηδη
            $error = "Υπάρχει ήδη λογαριασμός με αυτό το e-mail.";
        }
    }

    //αν το $error εξακολουθει να ειναι κενο, πλεον μπορουμε να γραψουμε τα στοιχεια του χρηστη στη βαση 
    if ($error == "") {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        //η συναρτηση password_hash() μετατρεπει τον κωδικο σε hash 
        // hash: μια μεγαλη συμβολοσειρα απο την οποια ΔΕΝ μπορε =ι να βρεθει πισω ο κωδικος
        //δλδ αν κλαπει η βαση δεδομενων, οι κωδικοι ΔΕΝ φαινονται  
        // θα ετοιμασουμ ενα ακομη prepared statement με SQL για την εισαγωγη τωβ στοιχειων 
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_parαm("sssi", $username, $email, $password, $role_id);
        $stmt->execute();
        
        header("Location: login.php?registered=1"); //η header("Location...") στελνει το browser σε αλλη σελιδα 
        exit; //σταματα, μην τρεξεις τπτ αλλο σε αυτη τη σελιδα 
    }
}
?>

<!DOCTYPE html>
<html lang= "el">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content= "width=device-width, initial-scale=1.0">
        <title> Εγγραφή στη Equilend</title>
        <link rel="stylesheet" href="css/style.css">
        <script scr="js/script.js"></script>
</head>
<body>
    <div class="box">
        <h2>Εγγραφή ωέου χρήστη</h2>
        <?php if ($error !="") {echo '<p class="error">'.$error. '</p>';}?>

        <form method = "POST" action="register.php" onsubmit="return validateRegister()" novalidate>
        //δημιουργια φορμας. Το method="POST" μαζι με το action=register.php -> στειλε τα δεδομενα στη 


        <label for="username">Username(τουλάχιστον 5 χαρακτήρες)</label>
        <input type="text" id="username" name="username">

        <label for="email">E-mail</label>
        <input type="text" id="email" name="email">

        <label for="password">Password (τουλάχιστον 6 χαρακτήρες)</label>
        <input type="password" id="password" name="password">

        <label for="role_id">Ρόλος</label>
        <select id="role_id" name="role_id">
            <option value="">--Επιλέξτε--</option>
            <option value="1">Φοιτητής</option>
            <option value="2">Τεχνικός</option>
        </select>

        <label for="code">Κωδικός Εγγραφής</label>
        <input type="text" id="code" name="code">
        <button type="submit"></button>

        </form>

        <p>Εχετέ ήδη λογαριασμό;
        <a href="login.php">Σ΄θνδεση</a> </p>
        <p> <a href="index.php">Αρχική σελίδα </a></p>
    </div>
</body>
</html>








