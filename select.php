<?php
require_once('function.php');
$pdo = db_conn();

// データ取得SQL
$sql = "SELECT id, session_id, LEFT(input_json, 100) as input_preview, memo, created_at 
        FROM gm_hojokin_table 
        ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$status = $stmt->execute();

if ($status === false) {
    sql_error($stmt);
}

$values = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>判定履歴一覧</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            max-width: 1200px;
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
        h1 {
            color: #333;
            border-bottom: 3px solid #4CAF50;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        a {
            color: #4CAF50;
            text-decoration: none;
            margin-right: 10px;
        }
        a:hover {
            text-decoration: underline;
        }
        .nav-link {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border-radius: 4px;
        }
        .delete-link {
            color: #f44336;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>判定履歴一覧</h1>
        
        <a href="index.php" class="nav-link">新規判定に戻る</a>
        
        <?php if (count($values) === 0): ?>
            <p>判定履歴がありません。</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>セッションID</th>
                        <th>メモ</th>
                        <th>登録日時</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($values as $v): ?>
                        <tr>
                            <td><?= h($v['id']) ?></td>
                            <td><?= h($v['session_id']) ?></td>
                            <td><?= h($v['memo'] ?? '') ?></td>
                            <td><?= h($v['created_at']) ?></td>
                            <td>
                                <a href="detail.php?id=<?= h($v['id']) ?>">詳細</a>
                                <a href="delete.php?id=<?= h($v['id']) ?>" class="delete-link" onclick="return confirm('本当に削除しますか？')">削除</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
