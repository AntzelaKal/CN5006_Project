<?php


session_start();

/**
 * Ελέγχει αν ο χρήστης είναι συνδεδεμένος, αλλιώς ανακατευθύνει στη σύνδεση.
 */
function checkLogin(){
    if(!isset($_SESSION['user_id'])){ 

        header("Location: login.php");
        exit;
    }
}

/**
 * Επιτρέπει την πρόσβαση μόνο στον ρόλο που δίνεται, αλλιώς εμφανίζει "Forbidden Action".
 *
 * @param int $role_id 1 = μέλος, 2 = βιβλιοθηκονόμος
 */
function checkRole($role_id){
 checkLogin(); 
  if ($_SESSION['role_id']!=$role_id){
    http_response_code(403); 

    echo '<meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, inital-scale=1.0">';
    echo '<link rel="stylesheet" href="css/style.css">';
    echo '<div class="box">';
    echo '<h2>Forbidden Action </h2>'; 
    echo '<p>   Δεν έχετε δικαίωμα προσβασης σε αυτή τη σελίδα </p> ';
    echo '<a href="dashboard.php">Επιστροφή στο dashboard </a>';
    echo '</div>';
    exit;

  }
}
