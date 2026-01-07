<?php
    /**status_code.php を呼び出します */
    require_once('config/status_codes.php');

    /**ランダムでstatus_codeから４組引数を取り出し変数へ取り込む。選択肢となる組み合わせ */
    $require_numbers = array_rand($status_codes, 4);
    
    /** require_numbersの引数からデータを読み込み直し変数へ取り込む。 */
    foreach($require_numbers as $index){
        $options[] = $status_codes[$index];
    }
    /**ランダムで配列から１つデータを抽出する。答えとなる選択肢。 */
    $question = $options[mt_rand(0,3)];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/sanitize.css">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
    <header class="header">
        <div class="header__inner">
            <a href="/php04" class="header__logo">Stats Code Quiz</a>
        </div>
    </header>
    <div class="quiz__content">
        <div class="question">
        <p class="question__text">Q. 以下の内容に当てはまるステータスコードを選んでください</p>
        <!--答えの説明部分を問題文として表示-->
        <p class="question__text"><?php echo $question['description'] ?></p>
        </div>
    </div>
<!--回答を送るためのform。methodはpostを選択。送信先はresult.php-->
    <form action="result.php" class="quiz-form" method = "post">
<!--答えの選択肢を送るため。hiddenにすることにより回答者にみえないのとvalueの値が送信時に送られる-->
        <input type="hidden" name="answer_code" value="<?php echo $question['code']?>">
        <div class="quiz-form__item">
            <!--問題文の選択肢を作成。foreachを使うことにより分解-->
        <?php foreach($options as $option):?>        
            <div class="quiz-form__label">
                <input type="radio" class="quiz-form__radio" id="<?php echo $option['code']?>" name="option" value="<?php echo $option['code']?>">
                <label class="quiz-form__label" for="<?php echo $option['code']?>"><?php echo $option['code']?></label>
            </div>
        <?php endforeach ?>
        </div>
        <div class="quiz-form__button">
            <button class="quiz-form__button-submit" type="submit">回答</button>
        </div>
    </form>
</body>
</html>