<?php
// データベース接続設定
$host = 'localhost';
$dbname = 'gs_db_class'; // あなたのデータベース名
$username = 'root';
$password = ''; // XAMPPのデフォルトは空

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    exit('データベース接続失敗: ' . $e->getMessage());
}
?>