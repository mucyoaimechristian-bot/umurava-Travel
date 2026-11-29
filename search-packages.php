<?php require_once '../includes/functions.php';
$rows=package_rows($pdo,$_GET['experience']??'',(int)($_GET['destination']??0));
header('Content-Type: text/html; charset=utf-8');
if(!$rows) echo '<p class="empty">No matching packages yet. Submit a booking request and our team will help plan a custom trip.</p>';
foreach($rows as $p) echo package_card($p);
