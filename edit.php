<?php 
include "db.php"; 
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head><title>Edit Student</title></head>
<body>

<h2>Edit Student</h2>
<form method="POST">
Name: <input type="text" name="name" value="<?= $data['name']; ?>"><br><br>
Email: <input type="email" name="email" value="<?= $data['email']; ?>"><br><br>
Course: <input type="text" name="course" value="<?= $data['course']; ?>"><br><br>
Age: <input type="number" name="age" value="<?= $data['age']; ?>"><br><br>
Action: <input type="text" name="action" value="<?= $data['action']; ?>"><br><br>

<button type="submit" name="update">Update</button>
</form>

<?php
if(isset($_POST["update"])){
    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=?, age=?, action=? WHERE id=?");
    $stmt->bind_param("sssisi", $_POST['name'], $_POST['email'], $_POST['course'], $_POST['age'], $_POST['action'], $id);
    $stmt->execute();
    echo "Updated! <a href='index.php'>Back to List</a>";
}
?>
</body>
</html>
