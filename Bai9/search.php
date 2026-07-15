<?php
require '../Bai1/connect.php';

$search_result = [];
$keyword = '';

if (isset($_GET['keyword'])) {
    $keyword = trim($_GET['keyword']);
    // Sử dụng Prepared Statement để chống SQL Injection
    $stmt = $conn->prepare("SELECT * FROM students WHERE name LIKE ?");
    $stmt->execute(["%$keyword%"]);
    $search_result = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm sinh viên</title>
</head>
<body>
    <h2>Tìm kiếm sinh viên theo tên</h2>
    <form method="get">
        <input type="text" name="keyword" placeholder="Nhập tên cần tìm..." value="<?= htmlspecialchars($keyword) ?>" required>
        <button type="submit">Tìm</button>
        <?php if ($keyword !== ''): ?>
            <a href="search.php">Xóa bộ lọc</a>
        <?php endif; ?>
    </form>

    <br>

    <?php if (isset($_GET['keyword'])): ?>
        <h3>Kết quả tìm kiếm cho từ khóa: "<?= htmlspecialchars($keyword) ?>"</h3>
        <?php if (count($search_result) > 0): ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>SĐT</th>
                </tr>
                <?php foreach ($search_result as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Không tìm thấy sinh viên nào khớp với từ khóa.</p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>