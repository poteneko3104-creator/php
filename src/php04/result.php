<?php
/** status_codes.phpの呼び出し **/
require_once('config/status_codes.php');
/** 答えのコード番号の呼び出し **/
$answer_code = htmlspecialchars($_POST['answer_code'], ENT_QUOTES);
/** 回答した選択のコードを読み込み **/
$option = htmlspecialchars($_POST['option'], ENT_QUOTES);
/** 答えのコード番号と説明を変数に入れる **/
foreach($status_codes as $status_code){
    if($status_code['code']===$answer_code){
        $code = $status_code['code'];
        $description = $status_code['description'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result</title>
    <link rel="stylesheet" href="css/sanitize.css">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/result.css">
</head>
<body>
    <header class="header">
        <div class="header__inner">
            <a href="/php04" class="header__logo">Stats Code Quiz</a>
        </div>
    </header>
    <div class="result__content">
        <div class="result">
            <!-- 正解か不正解か判断し文字を表示する-->
            <?php IF($answer_code === $option): ?>
            <h2 class="result__text--correct">正解</h2>
            <?php else: ?>
            <h2 class="result__text--incorrect">不正解</h2>
            <?php endif; ?>
        </div>
        <div class="answer-table">
            <table class="answer-table__inner">
            <!--答えのステータスコードの表示-->
                <tr class="answer-table__row">
                    <th class="answer-table__header">ステータスコード</th>
                    <td class="answer-table__text">
                        <?php echo $code ?>
                    </td>
                </tr>
            <!--答えの説明の表示-->
                <tr class="answer-table__row">
                    <th class="answer-table__header">説明</th>
                    <td class="answer-table__text">
                        <?php echo $description ?>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>