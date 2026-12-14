<?php

require_once "functions.php";

$training_id = get_text("id");

$training = find_training($training_id);

if ($training === null) {

    exit("対象の研修が見つかりません。");
}


$responses = find_responses($training_id);

$count = count($responses);

$averages = calculate_averages($responses);

$overall = calculate_overall($averages);

$distributions = calculate_distributions($responses);

$labels = get_labels();


$comment_groups = [

    [

        "title" => "学び・気づき",

        "description" => "受講者が得た学び",

        "class" => "learning",

        "comments" => get_comments($responses, 10)

    ],

    [

        "title" => "今後の実践",

        "description" => "職場で試してみたいこと",

        "class" => "action",

        "comments" => get_comments($responses, 11)

    ],

    [

        "title" => "阻害要因",

        "description" => "実践を妨げる可能性のあること",

        "class" => "barrier",

        "comments" => get_comments($responses, 12)

    ]

];


$design_items = [

    "背景・課題" => $training[5],

    "研修目的" => $training[6],

    "到達目標" => $training[7],

    "期待する行動変化" => $training[8]

];

?>

<!DOCTYPE html>
<html lang="ja">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>集計レポート | Learning Design Hub</title>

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

                <a href="index.php">研修管理</a>

                <a href="dashboard.php">横断ダッシュボード</a>

            </nav>

        </div>

    </header>

    <main class="container wide">

        <a href="index.php" class="back-link">
            ← 研修管理に戻る
        </a>

        <div class="page-heading">

            <div>

                <p class="eyebrow">TRAINING REPORT</p>

                <h2><?= h($training[2]) ?></h2>

                <span class="badge"><?= h($training[3]) ?></span>

                <span class="badge"><?= h($training[4]) ?></span>

            </div>

            <a href="input.php?id=<?= h($training_id) ?>"
                class="button secondary auto">

                アンケート画面

            </a>

        </div>

        <nav class="report-nav">

            <a href="#design">研修設計</a>

            <a href="#evaluation">平均評価</a>

            <a href="#distribution">回答分布</a>

            <a href="#comments">自由記述</a>

            <a href="#details">個別回答</a>

        </nav>

        <div class="stats-grid three">

            <div class="stat-card">

                <p>回答件数</p>

                <strong><?= $count ?></strong>

                <span>件</span>

            </div>

            <div class="stat-card">

                <p>5項目の平均評価</p>

                <strong><?= format_score($overall) ?></strong>

                <span>/ 5.00</span>

            </div>

            <div class="stat-card">

                <p>実践意欲</p>

                <strong><?= format_score($averages[4]) ?></strong>

                <span>/ 5.00</span>

            </div>

        </div>


        <!-- 研修設計 -->

        <section class="card report-section" id="design">

            <p class="eyebrow">01 / TRAINING DESIGN</p>

            <h3>研修設計情報</h3>

            <p class="description">
                研修実施時に設定した目的や期待する変化
            </p>

            <div class="detail-grid">

                <?php foreach ($design_items as $title => $text) { ?>

                    <div class="detail-card">

                        <h4><?= h($title) ?></h4>

                        <p><?= h($text) ?></p>

                    </div>

                <?php } ?>

            </div>

        </section>


        <!-- 平均評価 -->

        <section class="card report-section" id="evaluation">

            <p class="eyebrow">02 / EVALUATION</p>

            <h3>設問別の平均評価</h3>

            <p class="description">
                共通アンケート5項目の平均点
            </p>

            <?php if ($count === 0) { ?>

                <div class="empty-message">
                    まだアンケート回答がありません。
                </div>

            <?php } else { ?>

                <?php for ($i = 0; $i < 5; $i++) { ?>

                    <?php

                    $width = $averages[$i] / 5 * 100;

                    ?>

                    <div class="score-row">

                        <div class="score-heading">

                            <span>
                                Q<?= $i + 1 ?>.
                                <?= h($labels[$i]) ?>
                            </span>

                            <strong>
                                <?= format_score($averages[$i]) ?>
                            </strong>

                        </div>

                        <div class="bar-track">

                            <div class="bar-fill"
                                style="width: <?= $width ?>%;">
                            </div>

                        </div>

                        <div class="scale">

                            <span>0</span>
                            <span>1</span>
                            <span>2</span>
                            <span>3</span>
                            <span>4</span>
                            <span>5</span>

                        </div>

                    </div>

                <?php } ?>

                <div class="analysis-note">

                    平均点の高低だけでなく、
                    研修目的や回答分布と照らし合わせて
                    改善の方向性を検討しましょう。

                </div>

            <?php } ?>

        </section>


        <!-- 回答分布 -->

        <section class="card report-section" id="distribution">

            <p class="eyebrow">03 / DISTRIBUTION</p>

            <h3>回答分布</h3>

            <p class="description">
                評価のばらつきや回答者間の違いを確認する
            </p>

            <?php if ($count === 0) { ?>

                <div class="empty-message">
                    まだアンケート回答がありません。
                </div>

            <?php } else { ?>

                <div class="legend">

                    <?php for ($score = 1; $score <= 5; $score++) { ?>

                        <span>

                            <i class="score-color-<?= $score ?>"></i>

                            <?= $score ?>点

                        </span>

                    <?php } ?>

                </div>

                <?php for ($i = 0; $i < 5; $i++) { ?>

                    <div class="distribution-row">

                        <div class="score-heading">

                            <span>
                                Q<?= $i + 1 ?>.
                                <?= h($labels[$i]) ?>
                            </span>

                        </div>

                        <div class="stacked-bar">

                            <?php for ($score = 1; $score <= 5; $score++) { ?>

                                <?php

                                $number = $distributions[$i][$score];

                                $rate = percentage($number, $count);

                                ?>

                                <?php if ($number > 0) { ?>

                                    <div class="segment score-color-<?= $score ?>"
                                        style="width: <?= $rate ?>%;"
                                        title="<?= $score ?>点：<?= $number ?>件">

                                        <?php if ($rate >= 12) { ?>

                                            <?= round($rate) ?>%

                                        <?php } ?>

                                    </div>

                                <?php } ?>

                            <?php } ?>

                        </div>

                        <div class="distribution-numbers">

                            <?php for ($score = 1; $score <= 5; $score++) { ?>

                                <span>

                                    <?= $score ?>点：

                                    <?= $distributions[$i][$score] ?>件

                                </span>

                            <?php } ?>

                        </div>

                    </div>

                <?php } ?>

            <?php } ?>

        </section>


        <!-- 自由記述 -->

        <section class="card report-section" id="comments">

            <p class="eyebrow">04 / VOICE OF LEARNERS</p>

            <h3>学びと職場実践</h3>

            <p class="description">
                受講者の声から次の人材開発施策を考える
            </p>

            <div class="comment-grid">

                <?php foreach ($comment_groups as $group) { ?>

                    <div class="comment-column">

                        <div class="comment-header <?= h($group["class"]) ?>">

                            <h4><?= h($group["title"]) ?></h4>

                            <p><?= h($group["description"]) ?></p>

                            <span>
                                <?= count($group["comments"]) ?>件
                            </span>

                        </div>

                        <div class="comment-list">

                            <?php if (count($group["comments"]) === 0) { ?>

                                <p class="empty-message">
                                    まだコメントがありません。
                                </p>

                            <?php } ?>

                            <?php foreach ($group["comments"] as $comment) { ?>

                                <div class="comment-card">

                                    <?= h($comment) ?>

                                </div>

                            <?php } ?>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </section>


        <!-- 個別回答 -->

        <section class="card report-section" id="details">

            <p class="eyebrow">05 / RESPONSE DETAILS</p>

            <h3>個別回答一覧</h3>

            <p class="description">
                回答者ごとのアンケート結果
            </p>

            <details>

                <summary class="details-toggle">

                    個別回答を表示する（<?= $count ?>件）

                </summary>

                <div class="table-wrap">

                    <table class="response-table">

                        <thead>

                            <tr>

                                <th>回答日時</th>
                                <th>回答者番号</th>

                                <?php foreach ($labels as $label) { ?>

                                    <th><?= h($label) ?></th>

                                <?php } ?>

                                <th>学び・気づき</th>
                                <th>今後の実践</th>
                                <th>阻害要因</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php if ($count === 0) { ?>

                                <tr>

                                    <td colspan="10">
                                        まだ回答がありません。
                                    </td>

                                </tr>

                            <?php } ?>

                            <?php foreach ($responses as $index => $response) { ?>

                                <tr>

                                    <!-- 回答日時 -->
                                    <td><?= h($response[2]) ?></td>

                                    <!-- 回答者番号 -->
                                    <td>
                                        No.<?= sprintf("%03d", $index + 1) ?>
                                    </td>

                                    <!-- 評価項目と自由記述 -->
                                    <?php for ($i = 5; $i < 13; $i++) { ?>

                                        <td><?= h($response[$i]) ?></td>

                                    <?php } ?>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </details>

        </section>

        <div class="button-grid">

            <a href="index.php" class="button secondary">
                研修管理に戻る
            </a>

            <a href="dashboard.php" class="button">
                横断ダッシュボードを見る
            </a>

        </div>

    </main>

    <footer>Learning Design Hub</footer>

</body>

</html>