<?php include 'dbconfig.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="style.css"></head>
<body>
  <div class="header">
            <h1>📊 Enrollment Records</h1>
            <a href="index.html" class="back-btn">← Back</a>
        </div>
<div class="container">
  <h2>Enrollment Records</h2>
  <table style="margin:auto; background:#fff; border:1;">
    <tr>
      <th>Student Name</th>
      <th>Course</th>
      <th>Grade</th>
    </tr>
    <?php
    $sql = "SELECT s.studentName, c.courseName, r.grade
            FROM registrations r
            JOIN students s ON r.studentId = s.studentId
            JOIN courses c ON r.courseId = c.courseId";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
      echo "<tr><td>{$row['studentName']}</td><td>{$row['courseName']}</td><td>{$row['grade']}</td></tr>";
    }
    ?>
  </table>
</div>
</body>
</html>
