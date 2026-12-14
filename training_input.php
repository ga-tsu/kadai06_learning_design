<!DOCTYPE html>
<html lang="ja">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>研修登録 | Learning Design Hub</title>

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

        <a href="index.php" class="back-link">
            ← 研修管理に戻る
        </a>

        <div class="card">

            <p class="eyebrow">TRAINING DESIGN</p>

            <h2>新規研修登録</h2>

            <p class="description">
                研修の背景・目的・期待する変化を整理しましょう。
            </p>

            <form action="training_write.php" method="post">

                <h3 class="section-title">01　基本情報</h3>

                <div class="field">

                    <label for="title">研修名</label>

                    <input type="text"
                        id="title"
                        name="title"
                        placeholder="例：管理職向けAI活用研修"
                        required>

                </div>

                <div class="profile">

                    <div class="field">

                        <label for="department">事業部・組織</label>

                        <input type="text"
                            id="department"
                            name="department"
                            placeholder="例：A事業部"
                            required>

                    </div>

                    <div class="field">

                        <label for="target">育成対象</label>

                        <input type="text"
                            id="target"
                            name="target"
                            placeholder="例：課長層"
                            required>

                    </div>

                </div>

                <h3 class="section-title">02　研修設計</h3>

                <div class="field">

                    <label for="background">
                        背景・解決したい課題
                    </label>

                    <p class="hint">
                        なぜ、この研修を実施する必要があるのでしょうか？
                    </p>

                    <textarea id="background"
                        name="background"
                        rows="4"
                        placeholder="現在起きている問題や事業課題"
                        required></textarea>

                </div>

                <div class="field">

                    <label for="purpose">研修目的</label>

                    <p class="hint">
                        この研修を通じて、何を実現したいのでしょうか？
                    </p>

                    <textarea id="purpose"
                        name="purpose"
                        rows="4"
                        placeholder="研修を通じて実現したい状態"
                        required></textarea>

                </div>

                <div class="field">

                    <label for="goal">到達目標</label>

                    <p class="hint">
                        研修終了時に何ができるようになっていてほしいですか？
                    </p>

                    <textarea id="goal"
                        name="goal"
                        rows="4"
                        placeholder="研修終了時の具体的な到達状態"
                        required></textarea>

                </div>

                <div class="field">

                    <label for="behavior">期待する行動変化</label>

                    <p class="hint">
                        研修後、職場でどのような行動を期待しますか？
                    </p>

                    <textarea id="behavior"
                        name="behavior"
                        rows="4"
                        placeholder="職場で実践してほしい行動"
                        required></textarea>

                </div>

                <div class="notice">
                    研修を登録すると、共通アンケートを利用できるようになります。
                </div>

                <button type="submit" class="button">
                    研修を登録する
                </button>

            </form>

        </div>

    </main>

    <footer>Learning Design Hub</footer>

</body>

</html>