<?php include('config.php'); session_start(); ?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>เข้าสู่ระบบ</title>
  <style>
    body { font-family: Tahoma; background: #f4f4f4; padding: 40px; }
    form { background: white; padding: 20px; width: 350px; margin: auto; border-radius: 10px; }
    input, button { width: 100%; padding: 10px; margin-top: 8px; }
    button { background: #28a745; color: white; border: none; border-radius: 5px; }
  </style>
</head>
<body>
  <h2 align="center">เข้าสู่ระบบนักศึกษา</h2>
  <form method="POST" action="">
    <label>อีเมล</label>
    <input type="email" name="email" required>

    <label>รหัสผ่าน</label>
    <input type="password" name="password" required>

    <button type="submit" name="login">เข้าสู่ระบบ</button>
  </form>
</body>
</html>

<?php
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM students WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($pass, $row['password'])) {
            $_SESSION['student_id'] = $row['student_id'];
            $_SESSION['name'] = $row['name'];
            echo "<script>alert('เข้าสู่ระบบสำเร็จ!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('รหัสผ่านไม่ถูกต้อง');</script>";
        }
    } else {
        echo "<script>alert('ไม่พบนักศึกษานี้ในระบบ');</script>";
    }
}
?>