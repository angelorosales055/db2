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

$conn->query("CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dept_name VARCHAR(100) NOT NULL,
    dept_description TEXT
)");

$id = "";
$dept_name = "";
$dept_description = "";
$edit_mode = false;

// DELETE
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];
    $conn->query("DELETE FROM departments WHERE id = $delete_id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// EDIT
if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $result_edit = $conn->query("SELECT * FROM departments WHERE id = $edit_id");
    if ($result_edit && $result_edit->num_rows > 0) {
        $row = $result_edit->fetch_assoc();
        $id = $row['id'];
        $dept_name = $row['dept_name'];
        $dept_description = $row['dept_description'];
        $edit_mode = true;
    }
}

// SAVE
if (isset($_POST['save'])) {
    $dept_name = $conn->real_escape_string($_POST['dept_name']);
    $dept_description = $conn->real_escape_string($_POST['dept_description']);
    $conn->query("INSERT INTO departments (dept_name, dept_description)
                  VALUES ('$dept_name', '$dept_description')");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// UPDATE
if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $dept_name = $conn->real_escape_string($_POST['dept_name']);
    $dept_description = $conn->real_escape_string($_POST['dept_description']);
    $conn->query("UPDATE departments SET dept_name='$dept_name', dept_description='$dept_description' WHERE id=$id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$result = $conn->query("SELECT * FROM departments ORDER BY id ASC");
?>
<!DOCTYPE html>
<html>
<head><title>Department System</title></head>
<body>

<h2>Department Registration</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

    Department Name:<br>
    <input type="text" name="dept_name" required value="<?php echo htmlspecialchars($dept_name); ?>"><br><br>

    Department Description:<br>
    <input type="text" name="dept_description" value="<?php echo htmlspecialchars($dept_description); ?>"><br><br>

    <?php if ($edit_mode) { ?>
        <button type="submit" name="update">Update</button>
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>">Cancel</a>
    <?php } else { ?>
        <button type="submit" name="save">Save</button>
    <?php } ?>
</form>

<hr>

<h2>Department List</h2>

<table border="1" cellpadding="10" width="100%">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Action</th>
    </tr>
    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['dept_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['dept_description']) . "</td>";
            echo "<td>
                    <a href='?edit=" . $row['id'] . "'>Edit</a> |
                    <a href='?delete=" . $row['id'] . "' onclick=\"return confirm('Delete this record?')\">Delete</a>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No records found</td></tr>";
    }
    ?>
</table>

<br>
<a href="index.html">Back</a>

</body>
</html>
