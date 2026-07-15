<?php
require 'connect.php';

// Các cột được phép sắp xếp (Whitelisting) để tránh SQL Injection
$allowed_columns = ['id', 'name', 'email', 'phone'];
$allowed_orders = ['ASC', 'DESC'];

// Lấy tham số sắp xếp từ URL (Mặc định sắp xếp theo 'id' tăng dần 'ASC')
$sort_by = isset($_GET['sort']) && in_array($_GET['sort'], $allowed_columns) ? $_GET['sort'] : 'id';
$order = isset($_GET['order']) && in_array(strtoupper($_GET['order']), $allowed_orders) ? strtoupper($_GET['order']) : 'ASC';

// Đảo chiều sắp xếp cho lượt bấm tiếp theo
$next_order = ($order === 'ASC') ? 'DESC' : 'ASC';

// Tạo câu truy vấn động an toàn bằng các biến đã qua kiểm duyệt đầu vào (validated whitelist)
$sql = "SELECT * FROM students ORDER BY $sort_by $order";
$stmt = $conn->prepare($sql);
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sắp xếp danh sách sinh viên</title>
    <style>
        th a {
            text-decoration: none;
            color: #000;
        }
        th a:hover {
            text-decoration: underline;
        }
        .active-sort::after {
            content: " <?= ($order === 'ASC') ? '▲' : '▼' ?>";
            font-size: 0.8em;
        }
    </style>
</head>
<body>
    <h2>Danh sách sinh viên (Nhấp vào tiêu đề cột để sắp xếp)</h2>
    
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <!-- Nhấp tiêu đề cột sẽ đổi chiều sắp xếp hoặc đổi cột -->
                <th>
                    <a href="?sort=id&order=<?= ($sort_by === 'id') ? $next_order : 'ASC' ?>" class="<?= ($sort_by === 'id') ? 'active-sort' : '' ?>">ID</a>
                </th>
                <th>
                    <a href="?sort=name&order=<?= ($sort_by === 'name') ? $next_order : 'ASC' ?>" class="<?= ($sort_by === 'name') ? 'active-sort' : '' ?>">Họ tên</a>
                </th>
                <th>
                    <a href="?sort=email&order=<?= ($sort_by === 'email') ? $next_order : 'ASC' ?>" class="<?= ($sort_by === 'email') ? 'active-sort' : '' ?>">Email</a>
                </th>
                <th>
                    <a href="?sort=phone&order=<?= ($sort_by === 'phone') ? $next_order : 'ASC' ?>" class="<?= ($sort_by === 'phone') ? 'active-sort' : '' ?>">SĐT</a>
                </th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <br>
    <p><i>* Gợi ý: Bấm liên tiếp vào tiêu đề cột <b>Họ tên</b> hoặc <b>Email</b> để đảo chiều tăng dần/giảm dần.</i></p>
</body>
</html>