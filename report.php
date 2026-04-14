<?php
$host = "localhost";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS activity2_db");
$conn->select_db("activity2_db");

$search = "";
$search_sql = "";

if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $conn->real_escape_string($_GET['search']);
    $search_sql = "AND (employees.firstname LIKE '%$search%'
                    OR employees.lastname LIKE '%$search%'
                    OR departments.dept_name LIKE '%$search%')";
}

$result = $conn->query("
    SELECT employees.id, employees.firstname, employees.lastname,
           departments.dept_name, departments.dept_description
    FROM employees
    INNER JOIN departments ON employees.dept_id = departments.id
    WHERE 1=1 $search_sql
    ORDER BY employees.id ASC
");
?>
<!DOCTYPE html>
<html>
<head><title>Complete Report</title></head>
<body>

<h2>Complete Employee Report</h2>

<form method="GET">
    <input type="text" name="search" placeholder="Search employee or department" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
    <a href="<?php echo $_SERVER['PHP_SELF']; ?>">Reset</a>
</form>

<br>

<table border="1" cellpadding="10" width="100%">
    <tr>
        <th>ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Department</th>
        <th>Description</th>
    </tr>
    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['firstname']) . "</td>";
            echo "<td>" . htmlspecialchars($row['lastname']) . "</td>";
            echo "<td>" . htmlspecialchars($row['dept_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['dept_description']) . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No records found</td></tr>";
    }
    ?>
</table>

<br>
<a href="index.html">Back</a>

</body>
</html>
