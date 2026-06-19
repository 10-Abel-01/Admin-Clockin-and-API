<?php
require_once __DIR__ . "/../auth-check.php";
require_once __DIR__ . "/../../../clockin-api/config/connect.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $result = $conn->query("SELECT lampiran FROM lembur WHERE id_lembur = $id");
    if ($result && $row = $result->fetch_assoc()) {
        if (!empty($row['lampiran'])) {
            $filePath = __DIR__ . '/../../../clockin-api/storage/lembur/' . $row['lampiran'];
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }
    }
    $conn->query("DELETE FROM lembur WHERE id_lembur = $id");
}
header("Location: ../../lembur.php");
exit;
