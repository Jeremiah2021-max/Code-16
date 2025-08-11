<?php include 'dbconfig.php'; ?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
  <div class="header">
            <h1>✍️ Register Student</h1>
            <a href="index.html" class="back-btn">← Back</a>
        </div>

<form action="" method="post">
  <h2>Register Student for Course</h2>
  <input type="number" name="student_id" placeholder="Student ID" required>
  <input type="number" name="course_id" placeholder="Course ID" required>
  <input type="text" name="grade" placeholder="Grade (e.g. A, B+)" required>
  <button type="submit" name="submit">Register</button>
</form>
<?php
if (isset($_POST['submit'])) {
  $sid = $_POST['student_id'];
  $cid = $_POST['course_id'];
  $grade = $_POST['grade'];
  $sql = "INSERT INTO registrations (studentId, courseId, grade) VALUES ($sid, $cid, '$grade')";
  echo $conn->query($sql) ? "Registration successful." : "Error: " . $conn->error;
}
?>
</body>
</html>
