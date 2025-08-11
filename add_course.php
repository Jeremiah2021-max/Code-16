<?php include 'dbconfig.php'; ?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
  <div class="container">
    <div class="header">
            <h1>📚 Add New Course</h1>
            <a href="index.html" class="back-btn">← Back</a>
        </div>
        <form action="" method="post">
          <h2>Add Course</h2>
          <input type="text" name="course_name" placeholder="Course Name" required>
          <button type="submit" name="submit">Add Course</button>
        </form>
        <?php
        if (isset($_POST['submit'])) {
          $course = $_POST['course_name'];
          $sql = "INSERT INTO courses (courseName) VALUES ('$course')";
          echo $conn->query($sql) ? "Course added successfully." : "Error: " . $conn->error;
        }
        ?>
        </div>
</body>
</html>