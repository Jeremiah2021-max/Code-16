<?php include 'dbconfig.php'; ?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
  <div class="header">
            <h1>👨‍🎓 Add Student</h1>
            <a href="index.html" class="back-btn">← Back</a>
        </div>
<form action="" method="post">
  <h2>Add Student</h2>
  <input type="text" name="student_name" placeholder="Student Name" required>
  <select name="department_id" required>
    <option disabled selected>Select Department</option>
    <?php
    $res = $conn->query("SELECT departmentId, departmentName FROM departments");
    while ($row = $res->fetch_assoc()) {
      echo "<option value='{$row['departmentId']}'>{$row['departmentName']}</option>";
    }
    ?>
  </select>
  <button type="submit" name="submit">Add Student</button>
</form>
<?php
if (isset($_POST['submit'])) {
  $name = $_POST['student_name'];
  $dept = $_POST['department_id'];
  $sql = "INSERT INTO students (studentName, departmentId) VALUES ('$name', $dept)";
  echo $conn->query($sql) ? "Student added successfully." : "Error: " . $conn->error;
}
?>
</body>
</html>
