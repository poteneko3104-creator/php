<?php
function searchCityTime($city_name){
/**cities.phpを読み込み */
    require('config/cities.php');
    foreach($cities as $city){
        /**選択した都市名と合致するデータを読み込む */
        if($city['name']===$city_name){
            /**timezoneを指定して現在時刻を取得する */
            $date_time = new DateTime('', new DateTimeZone($city["time-zone"]));
        /**フォーマットを指定する */
            $time = $date_time -> format('H:i');
            /**取得した時間をcity配列に取り組む */
            $city['time'] =  $time;
            return $city;
        }
    }
}
