<?php
    require_once('function/search_city_time.php');
    $tokyo = searchCityTime('東京');
    $city = htmlspecialchars($_GET['city'], ENT_QUOTES);
    $comparison = searchCityTime($city);
?>

<!DOCTYPE html>
<html lang="jp">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/sanitize.css">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/ressult.css">
</head>
<body>
        <!--header部分-->
    <header class="header">
    <!--header部分の枠-->
        <div class="header-inner">
            <!--headerロゴ部分-->
            <a href="/php06" class="header-logo">World Clock</a>
        </div>
    </header>
    <main>
        <div class="result__content">
            <div class="result-cards">
                <div class="result-card">
                    <div class="result-card__img-wrapper">
                        <img src="img/<?php echo $tokyo['img']?>" alt="国旗" class="result-card__img">
                    </div>
                    <div class="result-card__body">
                        <p class="result-card__city"><?php echo $tokyo['name']?></p>
                        <p class="result-card__time"><?php echo $tokyo['time']?></p>
                    </div>
                    <div class="result-card__img-wrapper">
                        <img src="img/<?php echo $comparison['img']?>" alt="国旗" class="result-card__img">
                    </div>
                    <div class="result-card__body">
                        <p class="result-card__city"><?php echo $comparison['name']?></p>
                        <p class="result-card__time"><?php echo $comparison['time']?></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>