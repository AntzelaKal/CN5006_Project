<?php
include 'auth.php';
checkRole(1);
include 'db.php';
include 'Book.php';
$bookModel = new Book($conn);
$books = $bookModel -> getAllWithAvailability();

?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Βιβλία – BookRoom</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main>
        <h2>Βιβλία</h2>

        <table class="books-table">
            <tr>
                 <th>Τίτλος</th>
                 <th>Συγγραφέας</th>
                 <th>Κατηγορία</th>
                 <th>Έτος</th>
                 <th>Κατάσταση</th>
             </tr>
        <?php foreach ($books as $book) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($book['title']) . "</td>";
                echo "<td>" . htmlspecialchars($book['author']) . "</td>";
                echo "<td>" . htmlspecialchars($book['category']) . "</td>";
                echo "<td>" . $book['publication_year'] . "</td>";
                echo $book['available'] ? "<td class='available'>Διαθέσιμο</td>" : "<td class='unavailable'>Μη διαθέσιμο</td>";
                echo "</tr>";
            } 
        ?>
</table>



        <p><a href="dashboard.php">Επιστροφή στον πίνακα ελέγχου</a></p>
    </main>
</body>
</html>