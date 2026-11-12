<?php
require '../config.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
    $row = $mysqli->query("SELECT image FROM articles WHERE id=".$id)->fetch_assoc();
    $mysqli->query("DELETE FROM articles WHERE id=".$id);
    if ($row && $row['image'] && file_exists('../uploads/images/'.$row['image'])) unlink('../uploads/images/'.$row['image']);
}
header('Location: dashboard.php');
exit;
