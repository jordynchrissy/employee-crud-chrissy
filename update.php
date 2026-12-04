<?php
session_start();
require_once "config.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$error = "";

// Validate employee ID
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: error.php");
    exit;
}

// Retrieve existing employee information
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

$name = $employee["name"];
$address = $employee["address"];
$salary = $employee["salary"];

// Process updated information
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $token = $_POST["csrf_token"] ?? "";

    if (!is_string($token) || !hash_equals($_SESSION["csrf_token"], $token)) {
        http_response_code(403);
        exit("Invalid request.");
    }

    $name = trim($_POST["name"]);
    $address = trim($_POST["address"]);
    $salary = trim($_POST["salary"]);

    // Validate input
    if ($name === "" || $address === "" || $salary === "") {
        $error = "Please complete all fields.";
    } elseif (!is_numeric($salary) || $salary < 0 || $salary > 99999999.99) {
        $error = "Please enter a valid salary.";
    } elseif (strlen($name) > 100 || strlen($address) > 255) {
        $error = "Name or address is too long.";
    } else {

        // Update employee record
        $sql = "UPDATE employees 
                SET name = ?, address = ?, salary = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($link, $sql);

        mysqli_stmt_bind_param(
            $stmt, "ssdi", $name, $address, $salary, $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Unable to update employee.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee | Mini Office</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>mini office.</h1>
        <p>Employee Management System</p>
    </header>

    <main>
        <h2>Edit Employee</h2>
        <p>A bit of the ol' razzle dazzle.</p>

        <?php if ($error !== ""): ?>
            <p style="color: #b45c5c;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="update.php?id=<?= $id ?>">

        <input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

            <label for="name">Full Name</label>
            <input type="text" id="name" name="name"
                   value="<?= htmlspecialchars($name) ?>"
                   maxlength="100" required>

            <label for="address">Address</label>
            <textarea id="address" name="address"
                      maxlength="255" required><?= htmlspecialchars($address) ?></textarea>

            <label for="salary">Salary ($)</label>
            <input type="number" id="salary" name="salary"
                   value="<?= htmlspecialchars((string)$salary) ?>"
                   min="0" max="99999999.99"
                   step="0.01" required>

            <button type="submit">Save Changes</button>
            <a href="index.php" class="btn">Cancel</a>

        </form>
    </main>

</body>
</html>