<?php session_start(); if (!isset($_SESSION['student_id'])) { header("Location: login.php"); exit(); } ?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>ระบบประกาศของหาย</title>
  <style>
    body { font-family: Tahoma; background: #eef2f3; padding: 30px; text-align: center; }
    a { display: inline-block; margin: 10px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 8px; }
  </style>
</head>
<body>
  <h2>ยินดีต้อนรับ, <?php echo $_SESSION['name']; ?> 🎓</h2>
  <p>เลือกการทำงานที่ต้องการ</p>

  <a href="lost_form.php">แจ้งของหาย</a>
  <a href="found_form.php">แจ้งของที่พบ</a>
  <a href="logout.php">ออกจากระบบ</a>
</body>
</html>