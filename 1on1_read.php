<?php
// データまとめ用の空文字変数
$str = "";

// ファイルを開く
$file = fopen('data/text.txt', 'r');

// ファイルをロック
flock($file, LOCK_EX);

// fgets（）で１行ずつ取得＄lineに格納
if($file){
  while($line = fgets($file)){
    $str .="<tr><td>{$line}</td></tr>";
  }
}

// ロックを解除する
flock($file, LOCK_UN);

// ファイルを閉じる
fclose($file);


?>




<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1on1面談入力情報</title>
</head>
<body>

  <fieldset>
    <legend>1on1面談入力情報（一覧画面）</legend>
    <a href="1on1_input.php">入力画面</a>
    <table>
      <thead>
        <tr>
          <th>面談情報</th>
        </tr>
      </thead>
      <tbody>
       <?= $str ?>
      </tbody>
    </table>
  </fieldset>
    
</body>
</html>