<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Add Student</title></head>
<body>

<h2>Add New Student</h2>
<form method="POST">
Name: <input type="text" name="name" required><br><br>
Email: <input type="email" name="email" required><br><br>
Course: <input type="text" name="course" required><br><br>
Age: <input type="number" name="age" required><br><br>
Action: <input type="text" name="action" required><br><br>

<button type="submit" name="save">Save</button>
</form>

<?php
if(isset($_POST["save"])){
    $stmt = $conn->prepare("INSERT INTO students (name, email, course, age, action) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssds", $_POST['name'], $_POST['email'], $_POST['course'], $_POST['age'], $_POST['action']);
    $stmt->execute();
    echo "Student Added! <a href='index.php'>Go Back</a>";
}
?>
</body>
</html>
