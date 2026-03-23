<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

</head>

<body>
    <?php
    //set default timezone//
    date_default_timezone_set('UTC');
    // l to get the full day name//
    $date = date("l");
    // N to get the current day (1=Monday, 7=Sunday)//
    $today = date("N");



    // time for greeting//
    $time = date("G");
    $greeting = "";
    if ($time <= 12) {
        $greeting = " Its good morning ";
    } elseif ($time <= 18) {
        $greeting = "Its good afternoon";
    } else
        $greeting = "Its good evening";


    if ($today == 1) {
        echo "$greeting. $date: Start of the work week! Let's make it great!";
    } elseif ($today == "Tuesday || wednesday") {
        echo "Keep going! You're doing great!";
    } elseif ($today == "Thursday || Friday") {
        echo "Keep going! You're doing great!";
    } elseif ($today == "Friday") {
        echo "Keep going! You're doing great!";
    } else {
        echo "Today is Saturday-Sunday, Enjoy your weekend!";
    }

    ?>
</body>

</html>