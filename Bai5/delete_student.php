<?php
require '../Bai1\connect.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    try {
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->execute([$_GET['id']]);
    } catch (PDOException $e) {
        die("Lỗi khi xóa: " . $e->getMessage());
    }
}
header("Location: list_students.php");
exit;
?>