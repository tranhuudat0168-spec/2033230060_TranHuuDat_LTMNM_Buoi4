<?php
require 'connect.php';

// 1. SELECT dùng Prepared Statement (An toàn ngay cả khi không truyền tham số đầu vào)
$stmtSelect = $conn->prepare("SELECT * FROM students");
$stmtSelect->execute();
$students = $stmtSelect->fetchAll(PDO::FETCH_ASSOC);

// 2. Minh họa INSERT dùng Prepared Statement đặt tham số dạng Named Parameter (:name, :email...)[cite: 1]
if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    $stmtInsert = $conn->prepare("INSERT INTO students (name, email, phone) VALUES (:name, :email, :phone)");
    $stmtInsert->execute([
        ':name' => $name,
        ':email' => $email,
        ':phone' => $phone
    ]);
    header("Location: secure_crud.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Secure CRUD với Prepared Statement</title>
</head>
<body>
    <h2>Thêm sinh viên (Prepared Statement)</h2>
    <form method="post">
        <input type="text" name="name" placeholder="Họ tên" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="SĐT">
        <button type="submit" name="add">Lưu lại</button>
    </form>

    <br>
    <h2>Danh sách sinh viên hiện tại</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Họ tên</th>
            <th>Email</th>
            <th>SĐT</th>
        </tr>
        <?php foreach ($students as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>