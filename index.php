<?php
// PHPタグの前に改行やスペースがないか絶対確認！
session_start(['cookie_lifetime' => 0]); 
require_once('funcs.php');
loginCheck();

$user_name = $_SESSION['name'];

?>



<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⛳️ ラウンドデータ登録</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
 <header class="header" style="background: #2c3e50; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <strong style="font-size: 1.1rem;"><i class="fas fa-golf-ball"></i> ゴルフスコア管理</strong>
        <a href="index.php" style="color: white; text-decoration: none; margin-left: 15px; border-bottom: 2px solid #27ae60; padding-bottom: 3px;">
            <i class="fas fa-plus"></i> 登録
        </a>
        <a href="select.php" style="color: white; text-decoration: none; margin-left: 15px; opacity: 0.8;">
            <i class="fas fa-list"></i> My Page
        </a>
    </div>
    <div style="display: flex; align-items: center; gap: 15px;">
        <span style="font-size: 0.9rem;">ようこそ <?= h($_SESSION['name']) ?> さん</span>
        <a href="logout.php" 
           style="color: white; text-decoration: none; font-size: 0.9rem; background: rgba(255,255,255,0.1); padding: 5px 12px; border-radius: 4px;" 
           onclick="return confirm('ログアウトしますか？')">
            <i class="fas fa-sign-out-alt"></i> ログアウト
        </a>
    </div>
</header>

    <div class="container">
        <div class="form-card">
            <h2 style="text-align: center; color: #2c3e50; margin-bottom: 30px;">新規スコア登録</h2>
            
            <form method="post" action="insert.php">
                <div class="form-group">
                    <label>場所</label>
                    <input type="text" name="place" placeholder="ゴルフ場名を入力" required>
                </div>

                <div class="form-group">
                    <label>日付</label>
                    <input type="date" name="day" value="<?php echo date('Y-m-d'); ?>" required>
                </div>


<?php if (isset($_GET['success'])): ?>
    <script>alert('ログインに成功しました！');</script>
<?php endif; ?>






                <div class="form-group">
                    <label>天気</label>
                    <select name="weather">
                        <option value="晴れ">☀️ 晴れ</option>
                        <option value="曇り">☁️ 曇り</option>
                        <option value="雨">☔️ 雨</option>
                        <option value="雪">❄️ 雪</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>スコア</label>
                    <input type="number" name="score" placeholder="0" required>
                </div>

                <div class="form-group">
                    <label>備考（メモ）</label>
                    <textarea name="memo" placeholder="感想や反省点を記入"></textarea>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> データを登録する
                </button>
            </form>
        </div>
    </div>
</body>
</html>