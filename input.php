<?php

require_once "functions.php";

$training_id = get_text("id");

$training = find_training($training_id);

if ($training === null) {

    exit("対象の研修が見つかりません。");
}

$questions = get_questions();

?>

<!DOCTYPE html>
<html lang="ja">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>研修アンケート | Learning Design Hub</title>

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

        </div>

    </header>

    <main class="container">

        <div class="card">

            <p class="eyebrow">TRAINING FEEDBACK</p>

            <h2><?= h($training[2]) ?></h2>

            <p class="description">
                今日の学びを、明日からの仕事につなげましょう。
            </p>

            <div class="purpose">

                <h4>研修の目的</h4>

                <p><?= h($training[6]) ?></p>

            </div>

            <div class="purpose">

                <h4>研修の到達目標</h4>

                <p><?= h($training[7]) ?></p>

            </div>

            <form action="write.php" method="post">

                <input type="hidden"
                    name="training_id"
                    value="<?= h($training_id) ?>">

                <div class="profile">

                    <div class="field">

                        <label for="name">氏名</label>

                        <input type="text"
                            id="name"
                            name="name"
                            required>

                    </div>

                    <div class="field">

                        <label for="email">Email</label>

                        <input type="email"
                            id="email"
                            name="email"
                            required>

                    </div>

                </div>

                <h3 class="section-title">01　研修の評価</h3>

                <?php

                $i = 0;

                while ($i < count($questions)) {

                ?>

                    <div class="question">

                        <p class="question-title">

                            Q<?= $i + 1 ?>.

                            <?= h($questions[$i]) ?>

                        </p>

                        <div class="rating">

                            <?php

                            $score = 1;

                            while ($score <= 5) {

                            ?>

                                <label>

                                    <input type="radio"
                                        name="q<?= $i + 1 ?>"
                                        value="<?= $score ?>"
                                        required>

                                    <span><?= $score ?></span>

                                </label>

                            <?php

                                $score++;
                            }

                            ?>

                        </div>

                        <div class="rating-label">

                            <span>そう思わない</span>

                            <span>そう思う</span>

                        </div>

                    </div>

                <?php

                    $i++;
                }

                ?>

                <h3 class="section-title">02　学びと実践</h3>

                <div class="field">

                    <label for="learning">
                        Q6. 最も印象に残った学びや気づきは何ですか？
                    </label>

                    <textarea id="learning"
                        name="learning"
                        rows="4"
                        placeholder="今回の研修で得られた気づき"></textarea>

                </div>

                <div class="field">

                    <label for="action">
                        Q7. 明日からどのような行動を試してみたいですか？
                    </label>

                    <textarea id="action"
                        name="action"
                        rows="4"
                        placeholder="具体的に試してみたいこと"></textarea>

                </div>

                <div class="field">

                    <label for="barrier">
                        Q8. 実践する上で障害になりそうなことは何ですか？
                    </label>

                    <textarea id="barrier"
                        name="barrier"
                        rows="4"
                        placeholder="時間・職場環境・知識など"></textarea>

                </div>

                <button type="submit" class="button">
                    アンケートを送信する
                </button>

            </form>

        </div>

        <div class="page-link">

            <a href="index.php">研修管理に戻る</a>

        </div>

    </main>

    <footer>Learning Design Hub</footer>

</body>

</html>