<?php
// 1. GETでidを取得
$id = $_GET['id'];

// 2. DB接続
require_once('funcs.php');
$pdo = db_conn();

// 3. データ取得SQL
$stmt = $pdo->prepare("SELECT * FROM gs_db_kadai_ques03 WHERE id = :id");
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$status = $stmt->execute();

// 4. データ表示準備
if ($status == false) {
    sql_error($stmt);
} else {
    $result = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⛳️ ラウンドデータ編集</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
    <div class="header-title">⛳️ ラウンドデータ編集</div>
    <a href="select.php" class="back-link">
        <i class="fas fa-arrow-left"></i> 一覧へ戻る
    </a>
</header>

<div class="container">
    <div class="form-card">
        <form method="POST" action="update.php">
            
            <div class="form-group">
                <label for="day"><i class="far fa-calendar-alt"></i> プレー日</label>
                <input type="date" id="day" name="day" value="<?= h($result['day']) ?>">
            </div>

            <div class="form-group">
                <label for="place"><i class="fas fa-map-marker-alt"></i> ゴルフ場名</label>
                <input type="text" id="place" name="place" value="<?= h($result['place']) ?>" placeholder="コース名を入力">
            </div>

            <div class="form-group">
                <label for="weather"><i class="fas fa-cloud-sun"></i> 天気</label>
                <select name="weather" id="weather">
                    <option value="晴れ" <?= $result['weather'] == '晴れ' ? 'selected' : '' ?>>☀️ 晴れ</option>
                    <option value="曇り" <?= $result['weather'] == '曇り' ? 'selected' : '' ?>>☁️ 曇り</option>
                    <option value="雨" <?= $result['weather'] == '雨' ? 'selected' : '' ?>>☔️ 雨</option>
                    <option value="雪" <?= $result['weather'] == '雪' ? 'selected' : '' ?>>❄️ 雪</option>
                </select>
            </div>

            <div class="form-group">
                <label for="score"><i class="fas fa-golf-ball"></i> スコア</label>
                <input type="number" id="score" name="score" value="<?= h($result['score']) ?>" placeholder="0">
            </div>

            <div class="form-group">
                <label for="memo"><i class="far fa-sticky-note"></i> メモ</label>
                <textarea id="memo" name="memo" placeholder="今日の感想や反省点"><?= h($result['memo']) ?></textarea>
            </div>

            <input type="hidden" name="id" value="<?= h($result['id']) ?>">
            
            <button type="submit" class="btn-submit">
                <i class="fas fa-check"></i> 更新を保存する
            </button>
            
        </form>
    </div>
</div>

</body>
</html>