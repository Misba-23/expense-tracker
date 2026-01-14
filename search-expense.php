<?php
session_start();
include('includes/config.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Expense</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include('includes/header.php'); ?>
<?php include('includes/sidebar.php'); ?>

<div class="content">
    <h2>Search Expense by Department</h2>
    <form method="POST">
        <label>Select Department:</label>
        <select name="dept" required>
            <option value="">--Select--</option>
            <option value="Salary">Salary</option>
            <option value="Suppliers">Suppliers</option>
            <option value="Taxes">Taxes</option>
            <option value="Marketing">Marketing</option>
        </select>
        <input type="submit" name="search" value="Search">
    </form>

    <table border="1" style="margin-top:20px;">
        <tr>
            <th>Serial No</th>
            <th>Department</th>
            <th>Expense</th>
            <th>Date</th>
        </tr>

        <?php
        if(isset($_POST['search'])) {
            $dept = $_POST['dept'];
            $sql = "SELECT * FROM expenses WHERE department = :dept";
            $query = $dbh->prepare($sql);
            $query->bindParam(':dept', $dept, PDO::PARAM_STR);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);
            $cnt = 1;

            if($query->rowCount() > 0) {
                foreach($results as $row) {
                    echo "<tr>";
                    echo "<td>" . htmlentities($cnt++) . "</td>";
                    echo "<td>" . htmlentities($row->department) . "</td>";
                    echo "<td>" . htmlentities($row->amount) . "</td>";
                    echo "<td>" . htmlentities($row->date) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No data found</td></tr>";
            }
        }
        ?>
    </table>
</div>

</body>
</html>
