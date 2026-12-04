<?php
http_response_code(404);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found | Mini Office</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>mini office.</h1>
        <p>Employee Management System</p>
    </header>

    <main class="error-page">

        <h1 class="error-number">404</h1>

        <h2>Oopsie daisy! Something's missing.</h2>

        <p>
            The employee you're looking for may have been
            removed or does not exist. :(
        </p>

        <a href="index.php" class="btn">
            Back to Directory
        </a>

    </main>

</body>
</html>