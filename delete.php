<?php
session_start();
require_once "config.php";

$error = "";

// Validate employee ID
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: error.php");
    exit;
}

// Retrieve employee information
$sql = "SELECT * FROM employees WHERE id = ?";

$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$employee = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$employee) {
    header("Location: error.php");
    exit;
}

// Generate security token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Process deletion after confirmation
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Invalid request.");
    }

    $sql = "DELETE FROM employees WHERE id = ?";

    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Unable to delete employee.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Employee | Mini Office</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>mini office.</h1>
        <p>Employee Management System</p>
    </header>

    <main>
        <h2>Remove Employee</h2>
        <p>It's time to say goodbye.</p>

        <div class="delete-card">

            <div class="delete-icon">!</div>

            <h2>Are you sure?</h2>

            <p>
                You are about to remove
                <strong><?= htmlspecialchars($employee["name"]) ?></strong>
                from your employee directory.
            </p>

            <p>This action cannot be undone.</p>

            <?php if ($error !== ""): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST" action="delete.php?id=<?= $id ?>">

                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                <button type="submit" class="delete-btn">
                    Yes, Remove Employee
                </button>

                <a href="index.php" class="btn">Cancel</a>

            </form>

        </div>
    </main>

</body>
</html>