<?php

include 'auth.php';
checkLogin();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Πίνακας ελέγχου – BookRoom</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>BookRoom</h1>
        <nav>
            <a href="logout.php">Αποσύνδεση</a>
        </nav>
    </header>

    <main>
        <h2>Καλώς ήρθατε, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>

        <?php if ($_SESSION['role_id'] == 1) { ?>
            <p>Συνδεθήκατε ως Μέλος.</p>
            <ul class="menu">
                <li><a href="member_books.php">Βιβλία</a></li>
                <li><a href="member_reservations.php">Οι κρατήσεις μου</a></li>
                <li><a href="member_loans.php">Οι δανεισμοί μου</a></li>
            </ul>
        <?php } else { ?>
            <p>Συνδεθήκατε ως Βιβλιοθηκονόμος.</p>
            <ul class="menu">
                <li><a href="librarian_books.php">Βιβλία</a></li>
                <li><a href="librarian_reservations.php">Κρατήσεις</a></li>
                <li><a href="librarian_loans.php">Δανεισμοί</a></li>
            </ul>
        <?php } ?>
    </main>

    <footer>
        <p>&copy; 2026 Κεντρική Δημοτική Βιβλιοθήκη Θεσσαλονίκης</p>
    </footer>
</body>
</html>