<?php
session_start();
require_once('funcs.php');
loginCheck();


// エラーを画面に表示させる設定
ini_set("display_errors", 1);
error_reporting(E_ALL);

//1. POSTデータ取得（空の場合はnullを入れるなどの安全策）
$name    = $_SESSION["name"];

$place   = isset($_POST["place"])  ? $_POST["place"]    : "";
$day     = (isset($_POST["day"]) && $_POST["day"] !== "") ? $_POST["day"] : date("Y-m-d");
$weather = isset($_POST["weather"]) ? $_POST["weather"] : "";
$score   = isset($_POST["score"])   ? $_POST["score"]   : 0;
$memo    = isset($_POST["memo"])    ? $_POST["memo"]    : "";


//2. DB接続
$pdo = db_conn();
//funcs.phpでde_connとして関数化（ローカル・本番切り替えはfuncs.phpで）


// 3. SQL作成（テーブル名：gs_db_kadai_ques03）
$sql = "INSERT INTO gs_db_kadai_ques03(id, name, place, day, weather, score, memo, indate) 
        VALUES(NULL, :name, :place, :day, :weather, :score, :memo, sysdate())";

$stmt = $pdo->prepare($sql);


// 4. バインド変数
$stmt->bindValue(':name',    $name,    PDO::PARAM_STR);
$stmt->bindValue(':place',   $place,   PDO::PARAM_STR);
$stmt->bindValue(':day',     $day,     PDO::PARAM_STR);
$stmt->bindValue(':weather', $weather, PDO::PARAM_STR);
$stmt->bindValue(':score',   (int)$score, PDO::PARAM_INT);
$stmt->bindValue(':memo',    $memo,    PDO::PARAM_STR);

// 5. 実行
try {
    $status = $stmt->execute();
} catch (PDOException $e) {
    exit('SQLError:' . $e->getMessage());
}

// 6. 終了処理
header("Location: select.php");
exit();
?>