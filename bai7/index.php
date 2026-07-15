<?php
require 'connect.php';

// Lấy từ khóa tìm kiếm
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

// Thiết lập phân trang
$limit = 5; // Số dòng trên 1 trang
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

try {
    // 1. Truy vấn tổng số bản ghi (có lọc theo tìm kiếm)
    $sqlCount = "SELECT COUNT(*) FROM students WHERE name LIKE :keyword";
    $stmtCount = $conn->prepare($sqlCount);
    $stmtCount->execute([':keyword' => "%$keyword%"]);
    $totalRecords = $stmtCount->fetchColumn();
    $totalPages = ceil($totalRecords / $limit);

    // 2. Truy vấn lấy dữ liệu phân trang
    $sql = "SELECT * FROM students 
            WHERE name LIKE :keyword 
            ORDER BY id DESC 
            LIMIT :limit OFFSET :offset";
            
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi hệ thống: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên - Bài 7</title>
    <!-- Nhúng CSS Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <p class="text-success">Kết nối thành công!</p>
    <h2 class="mb-4">Danh sách sinh viên</h2>

    <!-- Form tìm kiếm -->
    <form method="get" class="row g-2 mb-3">
        <div class="col-auto">
            <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" class="form-control" placeholder="Nhập tên cần tìm">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
        </div>
        <?php if (!empty($keyword)): ?>
        <div class="col-auto">
            <a href="index.php" class="btn btn-secondary">Xóa bộ lọc</a>
        </div>
        <?php endif; ?>
    </form>

    <!-- Bảng hiển thị dữ liệu -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Họ và tên</th>
                <th>Email</th>
                <th>Số điện thoại</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($students): ?>
                <?php foreach ($students as $index => $row): ?>
                <tr>
                    <td><?= $offset + $index + 1 ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center text-muted">Không tìm thấy kết quả nào phù hợp</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Thanh phân trang (Pagination) -->
    <?php if ($totalPages > 1): ?>
    <nav>
        <ul class="pagination">
            <!-- Nút về đầu và trang trước -->
            <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&page=1">Đầu</a>
                </li>
                <li class="page-item">
                    <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&page=<?= $page - 1 ?>">Trước</a>
                </li>
            <?php endif; ?>

            <!-- Các nút số trang -->
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <!-- Nút trang sau và trang cuối -->
            <?php if ($page < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&page=<?= $page + 1 ?>">Sau</a>
                </li>
                <li class="page-item">
                    <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&page=<?= $totalPages ?>">Cuối</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>
</body>
</html>