<?php
// 1. POSTデータ取得
$place   = $_POST['place'];
$day     = $_POST['day'];     // detail.phpのname属性に合わせて'day'に変更
$weather = $_POST['weather'];
$score   = $_POST['score'];
$memo    = $_POST['memo'];
$id      = $_POST['id'];      // hiddenで送られてきたID

// 2. DB接続
require_once('funcs.php');
$pdo = db_conn();

// 3. データ更新SQL作成
// ※テーブルのカラム名が 'day' であることを前提に修正しています
$stmt = $pdo->prepare('UPDATE
                        gs_db_kadai_ques03
                     SET
                        place = :place,
                        day = :day,
                        weather = :weather,
                        score = :score,
                        memo = :memo
                    WHERE id = :id;');

// 4. バインド変数に値をセット
$stmt->bindValue(':place',   $place,   PDO::PARAM_STR);
$stmt->bindValue(':day',     $day,     PDO::PARAM_STR);
$stmt->bindValue(':weather', $weather, PDO::PARAM_STR);
$stmt->bindValue(':score',   (int)$score, PDO::PARAM_INT);
$stmt->bindValue(':memo',    $memo,    PDO::PARAM_STR);
$stmt->bindValue(':id',      $id,      PDO::PARAM_INT);

$status = $stmt->execute(); // 実行

// 5. データ登録処理後
if ($status === false) {
    // funcs.php の関数を使用
    sql_error($stmt);
} else {
    // 更新が終わったら一覧画面へ戻る
    redirect('select.php');
}