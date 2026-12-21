/**
 * Ελέγχει τη φόρμα εγγραφής πριν την υποβολή.
 */
function validateRegister() {
    var username= document.getElementById("username").value.trim(); 
    var email= document.getElementById("email").value.trim();
    var password= document.getElementById("password").value;
    var role= document.getElementById("role_id").value;
    var code= document.getElementById("code").value;

    if (username.length < 5) {
        alert("Το username πρέπει να έχει τουλάχιστον 5 χαρακτήρες.");
        return false;
    }

    if (email.indexOf("@") === -1){
        alert("Δώστε ένα έγκυρο e-mail.");
        return false;
    }

    if (password.length <6) {
        alert("Ο κωδικός πρέπει να έχει τουλάχιστον 6 χαρακτήρες.");
        return false;
    }

    if (role === "") {
        alert("Δεν έχεις επιλέξει ρόλο.");
        return false;
    }

    if (code === "") {
        alert("Δεν έχεις συμπληρώσει τον κωδικό εγγραφής.");
        return false;
    }
    return true;
}

/**
 * Ελέγχει τη φόρμα σύνδεσης πριν την υποβολή.
 */
function validateLogin() {
    var email= document.getElementById("email").value.trim();
    var password= document.getElementById("password").value;

    if (email == "" || password == "") {
        alert("Συμπληρώστε email και κωδικό.");
        return false;
    }

    if (email.indexOf("@") === -1){
        alert("Δώστε ένα έγκυρο e-mail.");
        return false;
    }

    return true;
}
