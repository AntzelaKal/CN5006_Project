<?php
session_start();


function checkLogin(){
    if(!isset($_SESSION['user_id'])){ 

        header("Location: login.php");
        exit;
    }
}

function checkRole($role_id){
 checkLogin(); 
  if ($_SESSION['role_id']!=$role_id){
    http_response_code(403); 

    echo '<meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, inital-scale=1.0">';
    echo '<link rel="stylesheet" href="css/style.css">';
    echo '<div class="box">';
    echo '<h2>Forbidden Action </h2>'; 
    echo '<p>   Δεν εχετε δικαιωμα προσβασης σε αυτή τη σελίδα </p> ';
    echo '<a href="dashboard.php">Επιστροφη στο dashboard </a>';
    echo '</div>';
    exit;

  }
}
