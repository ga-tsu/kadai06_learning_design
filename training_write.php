<?php

require_once "functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    exit("研修登録画面から送信してください。");
}


// 入力データの取得
$title = post_text("title");

$department = post_text("department");

$target = post_text("target");

$background = post_text("background");

$purpose = post_text("purpose");

$goal = post_text("goal");

$behavior = post_text("behavior");


// 入力チェック
if (
    $title === "" ||
    $department === "" ||
    $target === "" ||
    $background === "" ||
    $purpose === "" ||
    $goal === "" ||
    $behavior === ""
) {

    exit("すべての項目を入力してください。");
}


// IDと日時
$training_id = uniqid("T");

$time = date("Y/m/d H:i:s");


// 保存するデータ
$data = [

    $training_id,
    $time,
    $title,
    $department,
    $target,
    $background,
    $purpose,
    $goal,
    $behavior

];


// CSV保存
$result = save_csv(TRAININGS_FILE, $data);

if ($result === false) {

    exit("研修情報を保存できませんでした。");
}


// 研修管理画面に戻る
header("Location: index.php");

exit;