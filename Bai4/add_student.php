<?php
require '../Bai1/connect.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if (!empty($name) && !empty($email)) {
        try {
            $stmt = $conn->prepare("INSERT INTO students (name, email, phone) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $phone]);
            $message = "Thêm thành công!";
        } catch (PDOException $e) {
            $message = "Lỗi khi thêm: " . $e->getMessage();
        }
    } else {
        $message = "Vui lòng nhập đầy đủ Họ tên và Email!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sinh viên</title>
</head>
<body>
    <h2>Thêm sinh viên mới</h2>
    <?php if (!empty($message)) echo "<p><strong>$message</strong></p>"; ?>
    
    <form method="post">
        <label>Họ tên: </label> <input type="text" name="name" required><br><br>
        <label>Email: </label> <input type="email" name="email" required><br><br>
        <label>SĐT: </label> <input type="text" name="phone"><br><br>
        <button type="submit">Thêm sinh viên</button>
    </form>
</body>
</html>