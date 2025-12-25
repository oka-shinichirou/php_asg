<?php
// var_dump ($_POST);
// exit();

// データの受け取り
$name = $_POST['name'];
$target = $_POST['target'];
$good = $_POST['good'];
$bad = $_POST['bad'];
$consultation = $_POST['consultation'];
$improvement = $_POST['improvement'];
$submission = $_POST['submission'];

$danger_words = [
  "辞めたい",
  "退職",
  "退職を考えて",
  "もう無理",
  "無理",
  "限界",
  "続けられない",
  "居続ける理由がない",
  "環境を変えたい",
  "他の選択肢",
  "評価",
  "評価されていない",
  "報われない",
  "給与が見合わない",
  "給与",
  "合わない", 
  "将来が不安", 
  "将来像が描けない", 
  "成長できる気がしない",
  "疲れた",
  "忙しい",
  "余裕がない",
  "業務量が多い",
  "不安",
  "楽しくない",
  "悩んでいる",
];

foreach ($danger_words as $word) {
  if (mb_strpos($bad, $word) !== false) {
    $bad = "<span style='color:red; font-weight:bold;'>{$bad}</span>";
    break;
  }
}

$danger_words = [
  "辞めたい",
  "退職",
  "退職を考えて",
  "もう無理",
  "無理",
  "限界",
  "続けられない",
  "居続ける理由がない",
  "環境を変えたい",
  "他の選択肢",
  "評価",
  "評価されていない",
  "報われない",
  "給与が見合わない",
  "給与",
  "合わない", 
  "将来が不安", 
  "将来像が描けない", 
  "成長できる気がしない",
  "疲れた",
  "忙しい",
  "余裕がない",
  "業務量が多い",
  "不安",
  "楽しくない",
  "悩んでいる",
];

foreach ($danger_words as $word) {
  if (mb_strpos($consultation, $word) !== false) {
    $consultation = "<span style='color:red; font-weight:bold;'>{$consultation}</span>";
    break;
  }
}


// データ１件を１行にまとめる
$write_data = "{$submission} {$name} {$target} {$good} {$bad} {$consultation} {$improvement}\n";

// ファイルを開く、因数がaである部分に注目
$file = fopen('data/text.txt', 'a');

// ファイルをロックする
flock($file, LOCK_EX);

// 指定したファイルに指定したデータを書き込む
fwrite($file,$write_data);

// ファイルのロックを解除する
flock($file, LOCK_UN);

// ファイルを閉じる
fclose($file);

// データ入力画面に移動する
header("Location: 1on1_input.php");
exit();

?>