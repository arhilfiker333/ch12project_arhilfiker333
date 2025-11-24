<!--Aiden Hilfiker - 11/24/25*/-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Searching a Database with PHP and MySQL</title>
    <link rel="stylesheet" type="text/css" href="styles/main.css"/>
</head>
<body>
    <header>
        <h1>The Results</h1>
    </header>
    <main>
            <p>
                Aiden Hilfiker
            </p>
            <p>
                11/24/25
            </p>

    <?php
        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $email = trim($_POST["email"] ?? '');
            $email = filter_var($email, FILTER_SANITIZE_EMAIL);

            $db_host = "localhost";
            $db_user = "taus_web_user";
            $db_pass = "4T2NggjOV*SCX_s0";
            $db_name = "taus_data";

            $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

            if (!$conn) {
                die("<p class='message'>Database connection failed: " . mysqli_connect_error() . "</p>");
            }

            $stmt = mysqli_prepare($conn, "SELECT first_name, last_name, email FROM tbl_student WHERE email = ? LIMIT 1");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 's', $email);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_bind_result($stmt, $first_name, $last_name, $found_email);
                if (mysqli_stmt_fetch($stmt)) {
                    $safeFirst = htmlspecialchars($first_name, ENT_QUOTES, 'UTF-8');
                    $safeLast = htmlspecialchars($last_name, ENT_QUOTES, 'UTF-8');
                    $safeEmail = htmlspecialchars($found_email, ENT_QUOTES, 'UTF-8');
                    echo '<div class="message">Student found: ' . $safeFirst . ' ' . $safeLast . ' (' . $safeEmail . ')</div>';
                } else {
                    echo '<div class="message">No student found with that email address.</div>';
                }
                mysqli_stmt_close($stmt);
            } else {
                echo '<div class="message">Query preparation failed.</div>';
            }

            mysqli_close($conn);

            echo "<p><a href='index.php'>Return to search</a></p>";

        } else {
            echo "<p class='message'>Error: Form was not submitted correctly.</p>";
            echo "<p><a href='index.php'>Return to search</a></p>";
        }
    ?>

    </main>
    <footer>
    </footer>
</body>
</html>