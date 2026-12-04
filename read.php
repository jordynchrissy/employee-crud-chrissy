<?php
require_once "config.php";

// Validate the employee ID
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: error.php");
    exit;
}

// Retrieve the employee's information
$sql = "SELECT * FROM employees WHERE id = ?";

$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$employee = mysqli_fetch_assoc($result);

// Check whether the employee exists
if (!$employee) {
    header("Location: error.php");
    exit;
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Details | Mini Office</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>mini office.</h1>
        <p>Employee Management System</p>
    </header>

    <main>
        <h2>Employee Profile</h2>
        <p>Some more about our team member.</p>

        <div class="employee-profile">

            <div class="profile-avatar">
                <?= htmlspecialchars(mb_strtoupper(mb_substr($employee["name"], 0, 1))) ?>
            </div>

            <h2><?= htmlspecialchars($employee["name"]) ?></h2>

            <p>Employee #<?= $employee["id"] ?></p>

            <div class="profile-details">

                <label>Full Name</label>
                <p><?= htmlspecialchars($employee["name"]) ?></p>

                <label>Address</label>
                <p><?= htmlspecialchars($employee["address"]) ?></p>

                <label>Salary</label>
                <p>$<?= number_format($employee["salary"], 2) ?></p>

            </div>

            <a href="update.php?id=<?= $employee["id"] ?>" class="btn">
                Edit Profile
            </a>

            <a href="index.php" class="btn">
                Back to Directory
            </a>

        </div>
    </main>

</body>
</html>