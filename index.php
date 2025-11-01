<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "crud");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add record
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $conn->query("INSERT INTO users (name, email, mobile) VALUES ('$name', '$email', '$mobile')");
    header("Location: index.php");
    exit();
}

// Delete record
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: index.php");
    exit();
}

// Update record
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $conn->query("UPDATE users SET name='$name', email='$email', mobile='$mobile' WHERE id=$id");
    header("Location: index.php");
    exit();
}

// Get record for editing
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM users WHERE id=$id");
    $edit = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Management System</title>
    <style>
        body {
            font-family: Arial;
            margin: 30px;
            background: #f2f2f2;
        }
        h2 { text-align: center; }
        form {
            background: white;
            padding: 15px;
            width: 350px;
            margin: 0 auto 20px auto;
            border-radius: 8px;
            box-shadow: 0 0 5px gray;
        }
        input[type="text"], input[type="email"] {
            width: 90%;
            padding: 8px 8px;
            margin: 6px 0;
        }
        input[type="submit"], button {
            padding: 8px 16px;
            background: #007bff;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 5px;
        }
        input[type="submit"]:hover, button:hover {
            background: #0056b3;
        }
        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: center;
        }
        th { background: #007bff; color: white; }
        a {
            text-decoration: none;
            color: white;
            background: #28a745;
            padding: 4px 8px;
            border-radius: 4px;
        }
        a.delete { background: #dc3545; }
    </style>
</head>
<body>

<h2> CRUD Application </h2>

<!-- Form for Add / Edit -->
<form method="POST">
    <input type="hidden" name="id" value="<?php echo $edit['id'] ?? ''; ?>">
    <label>Name:</label>
    <input type="text" name="name" required value="<?php echo $edit['name'] ?? ''; ?>">
    <label>Email:</label>
    <input type="email" name="email" required value="<?php echo $edit['email'] ?? ''; ?>">
    <label>Mobile:</label>
    <input type="text" name="mobile" required value="<?php echo $edit['mobile'] ?? ''; ?>">
    
    <?php if ($edit): ?>
        <input type="submit" name="update" value="Update">
        <a href="index.php" style="background:gray;padding:6px 12px;border-radius:5px;">Cancel</a>
    <?php else: ?>
        <input type="submit" name="add" value="Add">
    <?php endif; ?>
</form>

<!-- Display Table -->
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Mobile</th>
        <th>Action</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM users");
    while ($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= $row['name']; ?></td>
        <td><?= $row['email']; ?></td>
        <td><?= $row['mobile']; ?></td>
        <td>
            <a href="index.php?edit=<?= $row['id']; ?>">Edit</a>
            <a href="index.php?delete=<?= $row['id']; ?>" class="delete" onclick="return confirm('Are you sure?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
