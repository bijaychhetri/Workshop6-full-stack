<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Student List</title></head>
<body>

<h2>Student Records</h2>
<a href="add.php">Add New Student</a><br><br>

<table border="1" cellpadding="8">
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Age</th><th>Action</th><th>Options</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM students");
while($row = $result->fetch_assoc()):
?>
<tr>
<td><?= $row['id']; ?></td>
<td><?= $row['name']; ?></td>
<td><?= $row['email']; ?></td>
<td><?= $row['course']; ?></td>
<td><?= $row['age']; ?></td>
<td><?= $row['action']; ?></td>
<td>
<a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
<a href="delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this student?');">Delete</a>
</td>
</tr>
<?php endwhile; ?>

</table>
</body>
</html>  
