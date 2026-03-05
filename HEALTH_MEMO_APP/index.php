<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>健康音声メモアプリ</title>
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
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 2em;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 0.95em;
        }
        .form-group {
            margin-bottom: 25px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }
        input[type="text"],
        select,
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        .audio-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        .audio-controls {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        button {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .btn-list {
            background: #28a745;
            color: white;
            display: inline-block;
            text-decoration: none;
            margin-top: 20px;
        }
        .btn-list:hover {
            background: #218838;
        }
        #recordingStatus {
            color: #dc3545;
            font-weight: 600;
            margin-top: 10px;
            display: none;
        }
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏥 健康音声メモアプリ</h1>
        <p class="subtitle">医療・健康に関するメモを音声または文字で記録できます</p>
        
        <div class="info-box">
            💡 症状、服薬記録、通院メモなどを記録して管理しましょう
        </div>

        <form action="insert.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">タイトル *</label>
                <input type="text" id="title" name="title" required placeholder="例: 2024年1月の通院記録">
            </div>

            <div class="form-group">
                <label for="category">カテゴリー</label>
                <select id="category" name="category">
                    <option value="症状">症状</option>
                    <option value="服薬">服薬</option>
                    <option value="通院">通院</option>
                    <option value="検査">検査</option>
                    <option value="その他">その他</option>
                </select>
            </div>

            <div class="audio-section">
                <label>🎤 音声メモ（任意）</label>
                <p style="color: #666; font-size: 0.9em; margin-bottom: 10px;">
                    音声で記録する場合は録音ボタンを押してください
                </p>
                <div class="audio-controls">
                    <button type="button" id="recordBtn" class="btn-secondary">録音開始</button>
                    <button type="button" id="stopBtn" class="btn-secondary" disabled>録音停止</button>
                </div>
                <div id="recordingStatus">● 録音中...</div>
                <audio id="audioPlayback" controls style="width: 100%; margin-top: 15px; display: none;"></audio>
                <input type="hidden" id="audioData" name="audio_data">
            </div>

            <div class="form-group">
                <label for="memo_text">テキストメモ</label>
                <textarea id="memo_text" name="memo_text" placeholder="症状の詳細、医師からの指示、気づいたことなどを記録"></textarea>
            </div>

            <button type="submit" class="btn-primary">💾 保存する</button>
        </form>

        <a href="list.php" class="btn-list">📋 保存したメモ一覧を見る</a>
    </div>

    <script>
        let mediaRecorder;
        let audioChunks = [];
        const recordBtn = document.getElementById('recordBtn');
        const stopBtn = document.getElementById('stopBtn');
        const recordingStatus = document.getElementById('recordingStatus');
        const audioPlayback = document.getElementById('audioPlayback');
        const audioDataInput = document.getElementById('audioData');

        recordBtn.addEventListener('click', async () => {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                mediaRecorder = new MediaRecorder(stream);
                audioChunks = [];

                mediaRecorder.ondataavailable = (event) => {
                    audioChunks.push(event.data);
                };

                mediaRecorder.onstop = () => {
                    const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                    const audioUrl = URL.createObjectURL(audioBlob);
                    audioPlayback.src = audioUrl;
                    audioPlayback.style.display = 'block';

                    const reader = new FileReader();
                    reader.readAsDataURL(audioBlob);
                    reader.onloadend = () => {
                        audioDataInput.value = reader.result;
                    };
                };

                mediaRecorder.start();
                recordBtn.disabled = true;
                stopBtn.disabled = false;
                recordingStatus.style.display = 'block';
            } catch (err) {
                alert('マイクへのアクセスが拒否されました。ブラウザの設定を確認してください。');
            }
        });

        stopBtn.addEventListener('click', () => {
            mediaRecorder.stop();
            mediaRecorder.stream.getTracks().forEach(track => track.stop());
            recordBtn.disabled = false;
            stopBtn.disabled = true;
            recordingStatus.style.display = 'none';
        });
    </script>
</body>
</html>