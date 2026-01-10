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
    <!--header部分-->
    <header class="header">
    <!--header部分の枠-->
        <div class="header-inner">
            <!--headerロゴ部分-->
            <a href="" class="header-logo">World Clock</a>
        </div>
    </header>
    <!--main部分の枠-->
    <main>
        <!--タイトルと検索枠-->
        <div class="search-form__content">
            <h2 class="search-form___content-title">日本と世界の時間を比較</h2>
        </div>
        <!--選択結果をresult.phpに飛ばす-->
        <form action="result.php" class="search-form" mathod="get">
            <!--検索枠-->
            <div class="search-form__item" >
                <select name="city" id="" class="search-form__item-select">
                    <option value="シドニー">シドニー</option>
                    <option value="上海">上海</option>
                    <option value="モスクワ">モスクワ</option>
                    <option value="ロンドン">ロンドン</option>
                    <option value="ヨハネスブルク">ヨハネスブルク</option>
                    <option value="ニューヨーク">ニューヨーク</option>
                </select>
            </div>
            <!--検索ボタン分-->
            <div class="search-form__button">
                <button class="search-form__submit-btn">検索</button>
            </div>
        </form>
    </main>
</body>
</html>