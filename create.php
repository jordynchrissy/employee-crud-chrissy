<?php
session_start();
require_once "config.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        http_response_code(403);
        exit("Invalid request.");
    }
    
    $name = trim($_POST["name"]);
    $address = trim($_POST["address"]);
    $salary = trim($_POST["salary"]);

    // Validate the form
    if ($name === "" || $address === "" || $salary === "") {
        $error = "Please complete all fields.";
    } elseif (!is_numeric($salary) || $salary < 0 || $salary > 99999999.99) {
        $error = "Please enter a valid salary.";
    } elseif (strlen($name) > 100 || strlen($address) > 255) {
        $error = "Name or address is too long.";
    } else {

        // Insert employee into the database
        $sql = "INSERT INTO employees (name, address, salary)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($link, $sql);

        mysqli_stmt_bind_param($stmt, "ssd", $name, $address, $salary);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Unable to add employee.";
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
    <title>Add Employee | Mini Office</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>mini office.</h1>
        <p>Employee Management System</p>
    </header>

    <main>
        <h2>Add a New Employee</h2>
        <p>Let's welcome someone new to the team!</p>

        <?php if ($error !== ""): ?>
            <p style="color: #b45c5c;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="create.php">

        <input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

            <label for="name">Full Name</label>
            <input type="text" id="name" name="name"
                   placeholder="Enter employee's name"
                   maxlength="100" required>

            <label for="address">Address</label>
            <textarea id="address" name="address"
                      placeholder="Enter employee's address"
                      maxlength="255" required></textarea>

            <label for="salary">Salary ($)</label>
            <input type="number" id="salary" name="salary"
                   placeholder="0.00" min="0"
                   max="99999999.99" step="0.01" required>

            <button type="submit">Add Employee</button>
            <a href="index.php" class="btn">Cancel</a>

        </form>
    </main>

</body>
</html>