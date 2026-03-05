<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $category = $_POST['category'] ?? '';
    $memo_text = $_POST['memo_text'] ?? '';
    $audio_data = $_POST['audio_data'] ?? '';

    // バリデーション
    if (empty($title)) {
        die('タイトルは必須です。<a href="index.php">戻る</a>');
    }

    $audio_file = null;

    // 音声データがある場合、ファイルとして保存
    if (!empty($audio_data)) {
        // Base64データから実際のデータ部分を抽出
        $audio_data = str_replace('data:audio/webm;base64,', '', $audio_data);
        $audio_data = str_replace(' ', '+', $audio_data);
        $audio_binary = base64_decode($audio_data);

        // 保存ディレクトリの作成
        $upload_dir = 'uploads/audio/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // ファイル名の生成
        $filename = date('YmdHis') . '_' . uniqid() . '.webm';
        $filepath = $upload_dir . $filename;

        // ファイル保存
        if (file_put_contents($filepath, $audio_binary)) {
            $audio_file = $filename;
        }
    }

    try {
        $sql = "INSERT INTO health_memos (title, category, memo_text, audio_file, created_at) 
                VALUES (:title, :category, :memo_text, :audio_file, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':title', $title, PDO::PARAM_STR);
        $stmt->bindValue(':category', $category, PDO::PARAM_STR);
        $stmt->bindValue(':memo_text', $memo_text, PDO::PARAM_STR);
        $stmt->bindValue(':audio_file', $audio_file, PDO::PARAM_STR);
        
        $stmt->execute();

        // 成功時
        header('Location: list.php?success=1');
        exit();

    } catch (PDOException $e) {
        die('登録エラー: ' . $e->getMessage() . '<br><a href="index.php">戻る</a>');
    }
} else {
    header('Location: index.php');
    exit();
}
?>