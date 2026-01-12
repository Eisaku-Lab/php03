<?php
require_once('function.php');
$pdo = db_conn();

// IDを取得
$id = $_GET["id"] ?? null;

if (!$id) {
    redirect("select.php");
}

// データ取得SQL
$sql = "SELECT * FROM gm_hojokin_table WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$status = $stmt->execute();

if ($status === false) {
    sql_error($stmt);
}

$v = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$v) {
    echo "データが見つかりません。";
    exit;
}

// JSONをデコード
$input_data = json_decode($v['input_json'], true);
$result_data = json_decode($v['result_json'], true);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>判定詳細</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #333;
        }
        h1 {
            border-bottom: 3px solid #4CAF50;
            padding-bottom: 10px;
        }
        .info-section {
            background: #f9f9f9;
            padding: 15px;
            margin: 15px 0;
            border-radius: 4px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        .nav-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #4CAF50;
            text-decoration: none;
        }
        .nav-link:hover {
            text-decoration: underline;
        }
        pre {
            background: #f4f4f4;
            padding: 10px;
            border-radius: 4px;
            overflow-x: auto;
        }
        .result-card {
            background: #f9f9f9;
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
            border-left: 4px solid #4CAF50;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>判定詳細</h1>
        
        <a href="select.php" class="nav-link"> 一覧に戻る</a>
        
        <div class="info-section">
            <p><strong>ID:</strong> <?= h($v['id']) ?></p>
            <p><strong>セッションID:</strong> <?= h($v['session_id']) ?></p>
            <p><strong>登録日時:</strong> <?= h($v['created_at']) ?></p>
        </div>
        
        <h2>判定結果</h2>
        <?php if ($result_data && isset($result_data['candidates'])): ?>
            <?php foreach ($result_data['candidates'] as $candidate): ?>
                <div class="result-card">
                    <h3><?= $candidate['subsidy_id'] === 'monozukuri' ? 'ものづくり補助金' : '事業再構築補助金' ?></h3>
                    <p><strong>ゲート判定:</strong> <?= h($candidate['gate']) ?></p>
                    <p><strong>マッチ度スコア:</strong> <?= h($candidate['score']) ?> / 90</p>
                    <p><strong>判定理由:</strong></p>
                    <ul>
                        <?php foreach ($candidate['reasons'] as $reason): ?>
                            <li><?= h($reason) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <h2>入力データ</h2>
        <pre><?= h(json_encode($input_data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)) ?></pre>
        
        <h2>メモ編集</h2>
        <form method="POST" action="update.php">
            <input type="hidden" name="id" value="<?= h($v['id']) ?>">
            <div class="form-group">
                <label>メモ:</label>
                <textarea name="memo" rows="4"><?= h($v['memo'] ?? '') ?></textarea>
            </div>
            <button type="submit">更新する</button>
        </form>
    </div>
</body>
</html>
