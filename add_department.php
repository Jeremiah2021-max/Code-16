<?php include 'dbconfig.php'; ?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
  <div class="header">
            <h1>🏢 Add Department</h1>
            <a href="index.html" class="back-btn">← Back</a>
          </div>
<form action="" method="post">
  <input type="text" name="department_name" placeholder="Department Name" required>
  <input type="text" name="hod" placeholder="Head of Department" required>
  <button type="submit" name="submit">Add Department</button>
</form>
<?php
if (isset($_POST['submit'])) {
  $name = $_POST['department_name'];
  $hod = $_POST['hod'];
  $sql = "INSERT INTO departments (departmentName, HOD) VALUES ('$name', '$hod')";
  echo $conn->query($sql) ? "Department added successfully." : "Error: " . $conn->error;
}
?>
</body>
</html>
