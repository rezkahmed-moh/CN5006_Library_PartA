<?php
// Εδω βαζουμε το αρχειο για το login
require_once 'includes/auth.php';

// Μονο ο βιβλιοθηκαριος μπορει να μπει εδω
require_role(2);
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Το ονομα της σελιδας -->
    <title>Διαχείριση Βιβλίων</title>

    <!-- Bulma για το design -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">

    <!-- Το δικο μας CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Εδω ειναι το περιεχομενο της σελιδας -->
    <section class="section">
        <div class="container">

            <!-- Τιτλος της σελιδας -->
            <h1 class="title">Διαχείριση Βιβλίων</h1>

            <!-- Η σελιδα δεν ειναι ετοιμη ακομα -->
            <div class="notification is-info is-light">
                Σε κατασκευή
            </div>

            <!-- Κουμπι για επιστροφη -->
            <a href="dashboard.php" class="button">
                Πίσω
            </a>

        </div>
    </section>

</body>
</html>
