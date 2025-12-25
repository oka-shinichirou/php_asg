<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1on1面談</title>
</head>
<body>
  <form method="POST" action="1on1_confirm.php">
    <fieldset>
      <legend>1on1面談書き込みフォーム</legend>
      <a href="1on1_read.php">一覧画面</a>

      <div>
        氏名: <input type="text" name="name" style="width: 20%;">
      </div>

      <div>
        目標の進捗共有: <input type="text" name="target" style="width: 100%; height: 100px;">
      </div>

      <div>
        上手くいって【いる】事とその理由: <input type="text" name="good" style="width: 100%; height: 100px;">
      </div>

      <div>
        上手くいって【ない】事とその理由: <input type="text" name="bad" style="width: 100%; height: 100px;">
      </div>

      <div>
        業務面で相談したい事: <input type="text" name="consultation" style="width: 100%; height: 100px;">
      </div>

      <div>
        職場に対する提案や改善点: <input type="text" name="improvement" style="width: 100%; height: 100px;">
      </div>

      <div>
        提出日: <input type="date" name="submission">
      </div>

      <div>
        <button>送信</button>
      </div>

    </fieldset>
  </form>

  
    
</body>
</html>
