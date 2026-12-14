<?php

require_once "functions.php";


// 全データの取得
$all_trainings = get_trainings();

$all_responses = get_responses();


// 絞り込み条件の取得
$department = get_text("department");

$target = get_text("target");


// 選択肢の作成
$departments = get_unique_values($all_trainings, 3);

$targets = get_unique_values($all_trainings, 4);


// 対象研修の絞り込み
$trainings = filter_trainings(
    $all_trainings,
    $department,
    $target
);


// 対象回答の絞り込み
$responses = filter_responses(
    $all_responses,
    $trainings
);


// 全体サマリー
$summary = create_summary(
    $trainings,
    $responses
);


// 事業部別集計
$department_summary = group_summary(
    $trainings,
    $responses,
    3
);


// 育成対象別集計
$target_summary = group_summary(
    $trainings,
    $responses,
    4
);


// 研修横断比較
$comparison = create_training_comparison(
    $trainings,
    $responses
);


// 阻害要因一覧
$barriers = create_barrier_list(
    $trainings,
    $responses
);


$labels = get_labels();


// グループ別集計の表示設定
$group_sections = [

    [
        "title" => "事業部別の状況",
        "description" => "事業部ごとの研修実施状況と評価",
        "data" => $department_summary
    ],

    [
        "title" => "育成対象別の状況",
        "description" => "育成対象ごとの研修実施状況と評価",
        "data" => $target_summary
    ]

];

?>

<!DOCTYPE html>
<html lang="ja">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>横断ダッシュボード | Learning Design Hub</title>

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

                <a href="dashboard.php" class="active">
                    横断ダッシュボード
                </a>

            </nav>

        </div>

    </header>

    <main class="container wide">

        <div class="page-heading">

            <div>

                <p class="eyebrow">LEARNING ANALYTICS</p>

                <h2>人材開発ダッシュボード</h2>

                <p class="description">
                    研修を横断して、組織の人材開発の状況を把握する
                </p>

            </div>

        </div>


        <!-- 絞り込み -->

        <section class="card filter-card">

            <h3>分析対象を選択</h3>

            <form action="dashboard.php" method="get">

                <div class="filter-grid">

                    <div class="field">

                        <label for="department">事業部・組織</label>

                        <select name="department" id="department">

                            <option value="">すべての事業部</option>

                            <?php foreach ($departments as $item) { ?>

                                <option
                                    value="<?= h($item) ?>"
                                    <?= $department === $item
                                        ? "selected" : "" ?>>

                                    <?= h($item) ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <div class="field">

                        <label for="target">育成対象</label>

                        <select name="target" id="target">

                            <option value="">すべての育成対象</option>

                            <?php foreach ($targets as $item) { ?>

                                <option
                                    value="<?= h($item) ?>"
                                    <?= $target === $item
                                        ? "selected" : "" ?>>

                                    <?= h($item) ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <button type="submit" class="button">
                        絞り込む
                    </button>

                    <a href="dashboard.php" class="button secondary">
                        リセット
                    </a>

                </div>

            </form>

            <div class="filter-status">

                分析対象：

                <strong>
                    <?= $department === ""
                        ? "全事業部" : h($department) ?>
                </strong>

                ／

                <strong>
                    <?= $target === ""
                        ? "全育成対象" : h($target) ?>
                </strong>

            </div>

        </section>


        <!-- 全体サマリー -->

        <div class="stats-grid four">

            <div class="stat-card">

                <p>登録研修数</p>

                <strong><?= $summary["training_count"] ?></strong>

                <span>件</span>

            </div>

            <div class="stat-card">

                <p>回答総数</p>

                <strong><?= $summary["response_count"] ?></strong>

                <span>件</span>

            </div>

            <div class="stat-card">

                <p>5項目平均</p>

                <strong>
                    <?= format_score($summary["overall"]) ?>
                </strong>

                <span>/ 5.00</span>

            </div>

            <div class="stat-card">

                <p>実践意欲</p>

                <strong>
                    <?= format_score($summary["intention"]) ?>
                </strong>

                <span>/ 5.00</span>

            </div>

        </div>


        <!-- 共通評価項目 -->

        <section class="card report-section">

            <p class="eyebrow">01 / OVERALL EVALUATION</p>

            <h3>共通アンケートの全体傾向</h3>

            <p class="description">
                選択した研修の全回答を対象に集計しています。
            </p>

            <?php if (count($responses) === 0) { ?>

                <div class="empty-message">
                    対象となる回答がありません。
                </div>

            <?php } else { ?>

                <?php foreach ($labels as $i => $label) { ?>

                    <?php

                    $score = $summary["averages"][$i];

                    $width = $score / 5 * 100;

                    ?>

                    <div class="score-row">

                        <div class="score-heading">

                            <span><?= h($label) ?></span>

                            <strong><?= format_score($score) ?></strong>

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

            <?php } ?>

        </section>


        <!-- 事業部別・育成対象別 -->

        <div class="analytics-grid">

            <?php foreach ($group_sections as $section) { ?>

                <section class="card report-section">

                    <p class="eyebrow">02 / GROUP ANALYSIS</p>

                    <h3><?= h($section["title"]) ?></h3>

                    <p class="description">
                        <?= h($section["description"]) ?>
                    </p>

                    <div class="table-wrap">

                        <table class="compact-table">

                            <thead>

                                <tr>

                                    <th>区分</th>
                                    <th>研修数</th>
                                    <th>回答数</th>
                                    <th>平均</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($section["data"] as $group) { ?>

                                    <tr>

                                        <td><?= h($group["name"]) ?></td>

                                        <td><?= $group["training_count"] ?></td>

                                        <td><?= $group["response_count"] ?></td>

                                        <td class="score-cell">

                                            <?= format_score($group["overall"]) ?>

                                        </td>

                                    </tr>

                                <?php } ?>

                                <?php if (count($section["data"]) === 0) { ?>

                                    <tr>

                                        <td colspan="4">
                                            対象データがありません。
                                        </td>

                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                    </div>

                </section>

            <?php } ?>

        </div>


        <!-- 研修横断比較 -->

        <section class="card report-section">

            <p class="eyebrow">03 / TRAINING COMPARISON</p>

            <h3>研修横断比較</h3>

            <p class="description">
                共通の評価項目から研修ごとの特徴を把握する
            </p>

            <div class="table-wrap">

                <table class="comparison-table">

                    <thead>

                        <tr>

                            <th>研修名</th>

                            <th>事業部</th>

                            <th>育成対象</th>

                            <th>回答数</th>

                            <?php foreach ($labels as $label) { ?>

                                <th><?= h($label) ?></th>

                            <?php } ?>

                            <th>5項目平均</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($comparison as $item) { ?>

                            <tr>

                                <td>

                                    <a href="read.php?id=<?= h($item["id"]) ?>">

                                        <?= h($item["title"]) ?>

                                    </a>

                                </td>

                                <td><?= h($item["department"]) ?></td>

                                <td><?= h($item["target"]) ?></td>

                                <td><?= $item["response_count"] ?></td>

                                <?php foreach ($item["averages"] as $score) { ?>

                                    <td class="score-cell">

                                        <?= format_score($score) ?>

                                    </td>

                                <?php } ?>

                                <td class="score-cell">

                                    <?= format_score($item["overall"]) ?>

                                </td>

                            </tr>

                        <?php } ?>

                        <?php if (count($comparison) === 0) { ?>

                            <tr>

                                <td colspan="10">
                                    対象となる研修がありません。
                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

            <div class="analysis-note">

                評価点は研修の優劣を決めるものではありません。
                研修目的・育成対象・回答件数などと合わせて
                解釈してください。

            </div>

        </section>


        <!-- 実践阻害要因 -->

        <section class="card report-section">

            <p class="eyebrow">04 / BARRIERS TO PRACTICE</p>

            <h3>職場実践を妨げる要因</h3>

            <p class="description">
                研修を横断して受講者の声を把握する
            </p>

            <div class="barrier-summary">

                <strong><?= count($barriers) ?></strong>

                件のコメント

            </div>

            <div class="barrier-grid">

                <?php foreach ($barriers as $item) { ?>

                    <div class="barrier-card">

                        <div class="card-top">

                            <span class="badge">
                                <?= h($item["department"]) ?>
                            </span>

                            <span class="small-text">
                                <?= h($item["target"]) ?>
                            </span>

                        </div>

                        <p class="barrier-comment">
                            <?= h($item["comment"]) ?>
                        </p>

                        <a class="small-text"
                            href="read.php?id=<?= h($item["id"]) ?>">

                            <?= h($item["title"]) ?> →

                        </a>

                    </div>

                <?php } ?>

            </div>

            <?php if (count($barriers) === 0) { ?>

                <div class="empty-message">
                    対象となるコメントがありません。
                </div>

            <?php } ?>

        </section>

        <div class="analysis-note">

            本ダッシュボードの評価は受講者の自己申告に基づきます。
            実際の能力向上・行動変容・事業成果を
            直接測定したものではありません。

        </div>

    </main>

    <footer>Learning Design Hub</footer>

</body>

</html>