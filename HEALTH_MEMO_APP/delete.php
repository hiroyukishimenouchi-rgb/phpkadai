<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        die('IDが指定されていません。<a href="list.php">戻る</a>');
    }

    try {
        // 音声ファイルの情報を取得
        $sql = "SELECT audio_file FROM health_memos WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $memo = $stmt->fetch();

        // 音声ファイルが存在する場合は削除
        if ($memo && !empty($memo['audio_file'])) {
            $filepath = 'uploads/audio/' . $memo['audio_file'];
            if (file_exists($filepath)) {
                unlink($filepath);
            }
        }

        // データベースから削除
        $sql = "DELETE FROM health_memos WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        header('Location: list.php?deleted=1');
        exit();

    } catch (PDOException $e) {
        die('削除エラー: ' . $e->getMessage() . '<br><a href="list.php">戻る</a>');
    }
} else {
    header('Location: list.php');
    exit();
}
?>