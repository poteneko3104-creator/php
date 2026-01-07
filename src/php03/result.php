<?php
require_once('config/status_codes.php');
$answer_code = isset($_POST['answer_code']) ? htmlspecialchars($_POST['answer_code'], ENT_QUOTES): null;
$option = isset($_POST['option']) ? htmlspecialchars($_POST['option'],ENT_QUOTES):null;
/*if(!$_POST('option')){
    header('location:index.php');
}
$option = htmlspecialchars($_POST['option'], ENT_QUOTES);*/
/*if(isset($_POST['option'])){
    $option = htmlspecialchars($_POST['option'], ENT_QUOTES);
}else{
    header('location:index.php');
}*/
if(empty($option)){
    header('location:index.php');
    exit;}

    foreach($status_codes as $status_code){
        if($status_code['code'] === $answer_code){
            $code = $status_code['code'];
            $description = $status_code['description'];
        }
    }
    $result = $option === $code;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/sanitize.css">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/result.css">
</head>
<body>
    <header class="header">
        <div class="header__inner">
            <a href="/php03" class="header_logo">
                Status Quiz
            </a>
        </div>
    </header>
    <main>
        <div class="result__content">
            <div class="result">
                <?php if ($result): ?>
                <h2 class="result__text--correct">正解</h2>
                <?php else :?>
                <h2 class="result__text--incorrect">不正解</h2>
                <?php endif; ?>
            </div>
            <div class="answer-table">
                <table class="answer-table__inner">
                    <tr class="answer-table__row">
                        <th class="answer-table__header">ステータスコード</th>
                        <td class="answer-table__text">
                            <?php echo $code ?>
                        </td>
                    </tr>
                    <tr class="answer-table__row">
                        <th class="answer-table__header">説明</th>
                        <td class="answer-table__text">
                            <?php echo $description ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </main>

</body>
</html>