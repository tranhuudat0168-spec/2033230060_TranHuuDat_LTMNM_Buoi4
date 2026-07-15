<?php
require 'connect.php';

// 1. Lấy thông tin sinh viên cũ để đưa vào Form
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$student) {
        die("Không tìm thấy sinh viên!");
    }
} else if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("ID không hợp lệ!");
}

// 2. Xử lý khi Form Submit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    try {
        // Sửa lại lỗi cú pháp SQL bị quét thiếu dấu phẩy ở đề bài gốc
        $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, phone = ? WHERE id = ?");
        $stmt->execute([$name, $email, $phone, $id]);
        header("Location: list_students.php");
        exit;
    } catch (PDOException $e) {
        die("Lỗi cập nhật: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa thông tin sinh viên</title>
</head>
<body>
    <h2>Sửa thông tin sinh viên</h2>
    <form method="post">
        <input type="hidden" name="id" value="<?= htmlspecialchars($student['id']) ?>">
        
        <label>Họ tên: </label> 
        <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required><br><br>
        
        <label>Email: </label> 
        <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required><br><br>
        
        <label>SĐT: </label> 
        <input type="text" name="phone" value="<?= htmlspecialchars($student['phone']) ?>"><br><br>
        
        <button type="submit">Cập nhật</button>
        <a href="list_students.php">Hủy</a>
    </form>
</body>
</html>