<?php

require_once "functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    exit("アンケート画面から送信してください。");
}


// データの取得
$training_id = post_text("training_id");

$name = post_text("name");

$email = post_text("email");

$q1 = post_text("q1");

$q2 = post_text("q2");

$q3 = post_text("q3");

$q4 = post_text("q4");

$q5 = post_text("q5");

$learning = post_text("learning");

$action = post_text("action");

$barrier = post_text("barrier");


// 研修情報の確認
$training = find_training($training_id);

if ($training === null) {

    exit("対象の研修が見つかりません。");
}


// 入力チェック
if (
    $name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {

    exit("氏名とEmailを正しく入力してください。");
}


$scores = [$q1, $q2, $q3, $q4, $q5];

foreach ($scores as $score) {

    if (!in_array(
        $score,
        ["1", "2", "3", "4", "5"],
        true
    )) {

        exit("評価項目は1〜5で回答してください。");
    }
}


// IDと日時
$response_id = uniqid("R");

$time = date("Y/m/d H:i:s");


// 保存データ
$data = [

    $response_id,
    $training_id,
    $time,
    $name,
    $email,
    $q1,
    $q2,
    $q3,
    $q4,
    $q5,
    $learning,
    $action,
    $barrier

];


// CSV保存
$result = save_csv(RESPONSES_FILE, $data);

if ($result === false) {

    exit("アンケート回答を保存できませんでした。");
}

?>

<!DOCTYPE html>
<html lang="ja">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>回答完了 | Learning Design Hub</title>

    <link rel="stylesheet" href="css/style.css">

</head>
<body>

<header>

    <div class="header-inner">

        <a href="index.php" class="brand">
            Learning Design Hub
        </a>

        <p>研修をつくるたびに、組織の人材開発力が高まる。</p>

    </div>

</header>

<main class="container">

    <div class="card complete">

        <div class="check-icon">✓</div>

        <p class="eyebrow">THANK YOU</p>

        <h2>
            アンケートへのご協力<br>
            ありがとうございました。
        </h2>

        <p><?= h($training[2]) ?></p>

        <p><?= h($name) ?> さんの回答を保存しました。</p>

        <div class="purpose">

            <p>
                あなたの学びや気づきが、
                次の研修をより良くするための資産になります。
            </p>

        </div>

        <a href="input.php?id=<?= h($training_id) ?>"
           class="button">

            アンケート画面に戻る

        </a>

        <a href="index.php" class="button secondary">

            研修管理画面に戻る

        </a>

    </div>

</main>

<footer>Learning Design Hub</footer>

</body>
</html>