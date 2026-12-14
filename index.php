<?php

require_once "functions.php";

$trainings = get_trainings();

$all_responses = filter_responses(
    get_responses(),
    $trainings
);

?>

<!DOCTYPE html>
<html lang="ja">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>研修管理 | Learning Design Hub</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <header>

        <div class="demo-notice">

            <strong>学習用プロトタイプについて</strong>

            <p>
                本サイトは、プログラミング学習の一環として
                制作したプロトタイプです。
                掲載されている研修情報やアンケート結果は、
                動作確認用のダミーデータです。
            </p>

            <p>
                実在する企業・組織の情報、氏名、
                メールアドレスなどの個人情報や
                機密情報は入力しないでください。
            </p>

        </div>

        <div class="header-inner">

            <a href="index.php" class="brand">
                Learning Design Hub
            </a>

            <p>研修をつくるたびに、組織の人材開発力が高まる。</p>

            <nav class="main-nav">

                <a href="index.php" class="active">
                    研修管理
                </a>

                <a href="dashboard.php">
                    横断ダッシュボード
                </a>

            </nav>

        </div>

    </header>

    <main class="container wide">

        <div class="page-heading">

            <div>

                <p class="eyebrow">TRAINING MANAGEMENT</p>

                <h2>研修管理</h2>

                <p class="description">
                    研修の設計情報とアンケート結果を管理する
                </p>

            </div>

            <a href="training_input.php" class="button auto">
                ＋ 新規研修登録
            </a>

        </div>

        <div class="stats-grid">

            <div class="stat-card">

                <p>登録済み研修</p>

                <strong><?= count($trainings) ?></strong>

                <span>件</span>

            </div>

            <div class="stat-card">

                <p>アンケート回答総数</p>

                <strong><?= count($all_responses) ?></strong>

                <span>件</span>

            </div>

        </div>

        <div class="dashboard-banner">

            <div>

                <p class="eyebrow">LEARNING ANALYTICS</p>

                <h3>組織全体の人材開発を見渡す</h3>

                <p>
                    複数の研修のデータから、
                    組織の人材開発課題を発見する。
                </p>

            </div>

            <a href="dashboard.php" class="button auto">
                横断ダッシュボードを見る →
            </a>

        </div>

        <h3 class="section-title">登録済み研修</h3>

        <?php if (count($trainings) === 0) { ?>

            <div class="card empty">

                <h3>まだ研修が登録されていません</h3>

                <a href="training_input.php" class="button auto">
                    最初の研修を登録する
                </a>

            </div>

        <?php } ?>

        <div class="training-grid">

            <?php foreach ($trainings as $training) { ?>

                <?php

                $training_id = $training[0];

                $responses = select_responses(
                    $all_responses,
                    $training_id
                );

                $averages = calculate_averages($responses);

                $overall = calculate_overall($averages);

                ?>

                <div class="card training-card">

                    <div class="card-top">

                        <span class="badge">
                            <?= h($training[3]) ?>
                        </span>

                        <span class="small-text">
                            <?= h($training[1]) ?>
                        </span>

                    </div>

                    <h3><?= h($training[2]) ?></h3>

                    <p class="target">
                        対象：<?= h($training[4]) ?>
                    </p>

                    <div class="purpose">

                        <h4>研修目的</h4>

                        <p><?= h($training[6]) ?></p>

                    </div>

                    <div class="mini-stats">

                        <div>

                            <p>回答件数</p>

                            <strong><?= count($responses) ?></strong>

                            <span>件</span>

                        </div>

                        <div>

                            <p>5項目平均</p>

                            <strong><?= format_score($overall) ?></strong>

                            <span>/ 5.00</span>

                        </div>

                    </div>

                    <div class="button-grid">

                        <a class="button secondary"
                            href="input.php?id=<?= h($training_id) ?>">
                            アンケート
                        </a>

                        <a class="button"
                            href="read.php?id=<?= h($training_id) ?>">
                            集計レポート
                        </a>

                    </div>

                </div>

            <?php } ?>

        </div>

    </main>

    <footer>Learning Design Hub</footer>

</body>

</html>