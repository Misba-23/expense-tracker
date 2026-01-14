<?php
// Include necessary files
include_once "../init.php"; // for database connection
include_once "skeleton.php"; // common layout/header

$searchResults = [];
$totalExpenses = 0;
$department = '';

// Check for POST request
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["department"])) {
    $department = $_POST["department"];

    try {
        // Fetch matching entries from the expense table using 'Item' as Department
        $stmt = $pdo->prepare("SELECT * FROM expense WHERE Item = :department ORDER BY Date DESC");
        $stmt->bindParam(":department", $department);
        $stmt->execute();
        $searchResults = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calculate total cost
        $totalStmt = $pdo->prepare("SELECT SUM(Cost) as total FROM expense WHERE Item = :department");
        $totalStmt->bindParam(":department", $department);
        $totalStmt->execute();
        $totalRow = $totalStmt->fetch(PDO::FETCH_ASSOC);
        $totalExpenses = $totalRow['total'] ?? 0;
    } catch (PDOException $e) {
        echo "<p style='color:red;'>Database Error: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Search Expenses</title>
    <link rel="stylesheet" href="../static/css/12-search-expense.css">
    <style>
        .container {
            margin: 40px auto;
            max-width: 900px;
            text-align: center;
        }
        table {
            margin: 0 auto;
            border-collapse: collapse;
            width: 100%;
        }
        table, th, td {
            border: 1px solid #ccc;
            padding: 10px;
        }
        th {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body class="overlay-scrollbar">
<main class="main-content">
    <div class="container">
        <h2>Search Expenses by Department</h2>

        <form method="POST" style="margin-top: 20px;">
            <label for="department">Department:</label>
            <select name="department" id="department" required>
                <option value="">--Select Department--</option>
                <option value="HR">HR</option>
                <option value="Marketing">Marketing</option>
                <option value="Accounts">Accounts</option>
                <option value="Salary">Salary</option>
                <option value="Utility">Utility</option>
            </select>
            <button type="submit" style="margin-left: 10px;">Search</button>
        </form>

        <?php if (!empty($searchResults)): ?>
            <h3 style="margin-top: 30px;">Results for "<?php echo htmlspecialchars($department); ?>"</h3>
            <h2 style="margin: 10px 0;">Total Expenses: ₹ <?php echo number_format($totalExpenses, 2); ?></h2>
            <table>

                <thead>
                    <tr>
                        <th>Serial No.</th>
                        <th>Department</th>
                        <th>Expense</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($searchResults as $index => $expense): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo htmlspecialchars($expense['Item']); ?></td>
                            <td><?php echo "₹ " . number_format($expense['Cost'], 2); ?></td>
                            <td><?php echo htmlspecialchars($expense['Date']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
        <?php elseif ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
            <p style="color: red; margin-top: 20px;">No results found for "<?php echo htmlspecialchars($department); ?>"</p>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
