<?php
require_once 'db_connect.php';

// データ取得
try {
    $sql = "SELECT * FROM health_memos ORDER BY created_at DESC";
    $stmt = $pdo->query($sql);
    $memos = $stmt->fetchAll();
} catch (PDOException $e) {
    die('データ取得エラー: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>メモ一覧 - 健康音声メモアプリ</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #667eea;
            margin-bottom: 30px;
            font-size: 2em;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
        .btn-back {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-bottom: 30px;
            transition: all 0.3s;
        }
        .btn-back:hover {
            background: #5568d3;
            transform: translateY(-2px);
        }
        .memo-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            border-left: 5px solid #667eea;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .memo-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .memo-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }
        .memo-title {
            font-size: 1.3em;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        .memo-meta {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }
        .category-badge {
            background: #667eea;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
        }
        .date-text {
            color: #666;
            font-size: 0.9em;
        }
        .memo-content {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
            white-space: pre-wrap;
        }
        .audio-section {
            margin-top: 15px;
        }
        audio {
            width: 100%;
            max-width: 500px;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9em;
            transition: background 0.3s;
        }
        .btn-delete:hover {
            background: #c82333;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        .empty-state-icon {
            font-size: 4em;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 保存されたメモ一覧</h1>

        <?php if (isset($_GET['success'])): ?>
            <div class="success-message">
                ✓ メモを保存しました！
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="success-message">
                ✓ メモを削除しました
            </div>
        <?php endif; ?>

        <a href="index.php" class="btn-back">+ 新しいメモを追加</a>

        <?php if (empty($memos)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">📝</div>
                <p>まだメモが登録されていません</p>
                <p style="margin-top: 10px; font-size: 0.9em;">上のボタンから最初のメモを作成しましょう</p>
            </div>
        <?php else: ?>
            <?php foreach ($memos as $memo): ?>
                <div class="memo-card">
                    <div class="memo-header">
                        <div>
                            <div class="memo-title"><?= htmlspecialchars($memo['title']) ?></div>
                            <div class="memo-meta">
                                <span class="category-badge"><?= htmlspecialchars($memo['category']) ?></span>
                                <span class="date-text">
                                    📅 <?= date('Y年m月d日 H:i', strtotime($memo['created_at'])) ?>
                                </span>
                            </div>
                        </div>
                        <form action="delete.php" method="POST" style="margin: 0;" onsubmit="return confirm('本当に削除しますか？');">
                            <input type="hidden" name="id" value="<?= $memo['id'] ?>">
                            <button type="submit" class="btn-delete">削除</button>
                        </form>
                    </div>

                    <?php if (!empty($memo['memo_text'])): ?>
                        <div class="memo-content">
                            <?= htmlspecialchars($memo['memo_text']) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($memo['audio_file'])): ?>
                        <div class="audio-section">
                            <strong>🎤 音声メモ:</strong><br>
                            <audio controls>
                                <source src="uploads/audio/<?= htmlspecialchars($memo['audio_file']) ?>" type="audio/webm">
                                お使いのブラウザは音声再生に対応していません。
                            </audio>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>