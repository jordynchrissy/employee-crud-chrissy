<?php
require_once "config.php";

$result = mysqli_query($link, "SELECT * FROM employees");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Office | Employee Directory</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>mini office.</h1>
        <p>Employee Management System</p>
    </header>

    <main>
        <div class="dashboard-heading">
            <h2>Employee Directory</h2>
            <a href="create.php" class="btn">+ Add Employee</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Salary</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>

                    <tr>
                        <td><?= $row["id"] ?></td>
                        <td><?= htmlspecialchars($row["name"]) ?></td>
                        <td><?= htmlspecialchars($row["address"]) ?></td>
                        <td>$<?= number_format($row["salary"], 2) ?></td>
                        <td>
                            <a href="read.php?id=<?= $row["id"] ?>">View</a>
                            <a href="update.php?id=<?= $row["id"] ?>">Edit</a>
                            <a href="delete.php?id=<?= $row["id"] ?>">Delete</a>
                        </td>
                    </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5">No employees found.</td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </main>

</body>
</html>