<?php

date_default_timezone_set("Asia/Tokyo");

define("TRAININGS_FILE", __DIR__ . "/data/trainings.csv");
define("RESPONSES_FILE", __DIR__ . "/data/responses.csv");


// =========================
// 基本処理
// =========================


// XSS対策
function h($string) {

    return htmlspecialchars(
        (string)$string,
        ENT_QUOTES,
        "UTF-8"
    );
}


// POSTデータの取得
function post_text($key) {

    $value = $_POST[$key] ?? "";

    if (!is_string($value)) {
        exit("入力形式が正しくありません。");
    }

    return trim($value);
}


// GETデータの取得
function get_text($key) {

    $value = $_GET[$key] ?? "";

    if (!is_string($value)) {
        exit("入力形式が正しくありません。");
    }

    return trim($value);
}


// =========================
// CSV保存・読み込み
// =========================


function save_csv($filename, $data) {

    $file = fopen($filename, "a");

    if ($file === false) {
        return false;
    }

    if (!flock($file, LOCK_EX)) {

        fclose($file);

        return false;
    }

    $result = fputcsv($file, $data, ",", '"', "");

    fflush($file);

    flock($file, LOCK_UN);

    fclose($file);

    return $result !== false;
}


function read_csv($filename) {

    $rows = [];

    if (!file_exists($filename)) {
        return $rows;
    }

    $file = fopen($filename, "r");

    if ($file === false) {
        exit("データを読み込めませんでした。");
    }

    if (!flock($file, LOCK_SH)) {

        fclose($file);

        exit("データを読み込めませんでした。");
    }

    while (($data = fgetcsv(
        $file, 0, ",", '"', ""
    )) !== false) {

        if ($data === [null]) {
            continue;
        }

        $rows[] = $data;
    }

    flock($file, LOCK_UN);

    fclose($file);

    return $rows;
}


// =========================
// データ取得
// =========================


function get_trainings() {

    $rows = read_csv(TRAININGS_FILE);

    $results = [];

    foreach ($rows as $row) {

        if (count($row) === 9) {

            $results[] = $row;
        }
    }

    return $results;
}


function get_responses() {

    $rows = read_csv(RESPONSES_FILE);

    $results = [];

    foreach ($rows as $row) {

        if (count($row) !== 13) {
            continue;
        }

        $valid = true;

        for ($i = 5; $i <= 9; $i++) {

            if (!in_array(
                $row[$i],
                ["1", "2", "3", "4", "5"],
                true
            )) {

                $valid = false;
            }
        }

        if ($valid) {

            $results[] = $row;
        }
    }

    return $results;
}


// 研修IDから研修を取得
function find_training($training_id) {

    $trainings = get_trainings();

    foreach ($trainings as $training) {

        if ($training[0] === $training_id) {

            return $training;
        }
    }

    return null;
}


// 配列から対象研修の回答を取得
function select_responses($responses, $training_id) {

    $results = [];

    foreach ($responses as $response) {

        if ($response[1] === $training_id) {

            $results[] = $response;
        }
    }

    return $results;
}


// CSVから対象研修の回答を取得
function find_responses($training_id) {

    return select_responses(
        get_responses(),
        $training_id
    );
}


// =========================
// 共通アンケート
// =========================


function get_questions() {

    return [

        "研修内容は自分の仕事に役立つと感じましたか？",

        "研修で扱った内容を理解できましたか？",

        "研修の到達目標を達成できたと感じますか？",

        "学んだことを仕事で活用するイメージが持てましたか？",

        "学んだことを実際の仕事で試してみたいと思いますか？"

    ];
}


function get_labels() {

    return [

        "業務関連性",
        "理解度",
        "到達目標",
        "実践イメージ",
        "実践意欲"

    ];
}


// =========================
// STEP5：研修別集計
// =========================


function calculate_averages($responses) {

    $totals = [0, 0, 0, 0, 0];

    $averages = [null, null, null, null, null];

    $count = count($responses);

    if ($count === 0) {

        return $averages;
    }

    foreach ($responses as $response) {

        for ($i = 0; $i < 5; $i++) {

            $totals[$i] += (int)$response[$i + 5];
        }
    }

    for ($i = 0; $i < 5; $i++) {

        $averages[$i] = $totals[$i] / $count;
    }

    return $averages;
}


function calculate_overall($averages) {

    if ($averages[0] === null) {

        return null;
    }

    return array_sum($averages) / count($averages);
}


function calculate_distributions($responses) {

    $distributions = [];

    for ($i = 0; $i < 5; $i++) {

        $distributions[$i] = [

            1 => 0,
            2 => 0,
            3 => 0,
            4 => 0,
            5 => 0

        ];
    }

    foreach ($responses as $response) {

        for ($i = 0; $i < 5; $i++) {

            $score = (int)$response[$i + 5];

            $distributions[$i][$score]++;
        }
    }

    return $distributions;
}


function percentage($number, $total) {

    if ($total === 0) {

        return 0;
    }

    return $number / $total * 100;
}


function format_score($score) {

    if ($score === null) {

        return "—";
    }

    return number_format($score, 2);
}


function get_comments($responses, $column) {

    $comments = [];

    foreach ($responses as $response) {

        $comment = trim($response[$column]);

        if ($comment !== "") {

            $comments[] = $comment;
        }
    }

    return $comments;
}


// =========================
// STEP6：横断集計
// =========================


// 研修情報をIDで検索できる配列に変換
function create_training_map($trainings) {

    $map = [];

    foreach ($trainings as $training) {

        $map[$training[0]] = $training;
    }

    return $map;
}


// 事業部・育成対象の選択肢を取得
function get_unique_values($trainings, $column) {

    $values = [];

    foreach ($trainings as $training) {

        $value = $training[$column];

        if (!in_array($value, $values, true)) {

            $values[] = $value;
        }
    }

    sort($values);

    return $values;
}


// 事業部・育成対象による絞り込み
function filter_trainings(
    $trainings,
    $department,
    $target
) {

    $results = [];

    foreach ($trainings as $training) {

        if (
            $department !== "" &&
            $training[3] !== $department
        ) {

            continue;
        }

        if (
            $target !== "" &&
            $training[4] !== $target
        ) {

            continue;
        }

        $results[] = $training;
    }

    return $results;
}


// 絞り込まれた研修に対応する回答を取得
function filter_responses($responses, $trainings) {

    $training_map = create_training_map($trainings);

    $results = [];

    foreach ($responses as $response) {

        $training_id = $response[1];

        if (isset($training_map[$training_id])) {

            $results[] = $response;
        }
    }

    return $results;
}


// 研修・回答データのサマリーを作成
function create_summary($trainings, $responses) {

    $averages = calculate_averages($responses);

    return [

        "training_count" => count($trainings),

        "response_count" => count($responses),

        "averages" => $averages,

        "overall" => calculate_overall($averages),

        "intention" => $averages[4]

    ];
}


// 事業部別・育成対象別の集計
function group_summary(
    $trainings,
    $responses,
    $column
) {

    $groups = [];

    // グループごとに研修を分類
    foreach ($trainings as $training) {

        $key = $training[$column];

        if (!isset($groups[$key])) {

            $groups[$key] = [];
        }

        $groups[$key][] = $training;
    }

    $results = [];

    // グループごとに回答を集計
    foreach ($groups as $name => $items) {

        $group_responses = filter_responses(
            $responses,
            $items
        );

        $summary = create_summary(
            $items,
            $group_responses
        );

        $summary["name"] = $name;

        $results[] = $summary;
    }

    return $results;
}


// 研修ごとの比較データを作成
function create_training_comparison(
    $trainings,
    $responses
) {

    $results = [];

    foreach ($trainings as $training) {

        $items = select_responses(
            $responses,
            $training[0]
        );

        $summary = create_summary(
            [$training],
            $items
        );

        $summary["id"] = $training[0];

        $summary["title"] = $training[2];

        $summary["department"] = $training[3];

        $summary["target"] = $training[4];

        $results[] = $summary;
    }

    return $results;
}


// 研修情報と阻害要因を紐づける
function create_barrier_list(
    $trainings,
    $responses
) {

    $training_map = create_training_map($trainings);

    $results = [];

    foreach ($responses as $response) {

        $training_id = $response[1];

        $comment = trim($response[12]);

        if ($comment === "") {

            continue;
        }

        if (!isset($training_map[$training_id])) {

            continue;
        }

        $training = $training_map[$training_id];

        $results[] = [

            "comment" => $comment,

            "title" => $training[2],

            "department" => $training[3],

            "target" => $training[4],

            "id" => $training_id

        ];
    }

    return $results;
}