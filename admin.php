<?php
$connetion = pg_connect("host=localhost dbname=food user=postgres password='velocity 9'");
if ($connetion) {
};
$select = "SELECT * FROM book ";
$result = pg_query($connetion, $select);
$list1 = [];
$list2 = [];
$list3 = [];
$list4 = [];
$list5 = [];
$list6 = [];

while ($row = pg_fetch_assoc($result)) {
    $now1 = $row["name"];
    $now2 = $row["email"];
    $now3 = $row["phone"];
    $now4 = $row["address"];
    $now5 = $row["food"];
    $now6 = $row["time"];
    array_push($list1, $now1);
    array_push($list2, $now2);
    array_push($list3, $now3);
    array_push($list4, $now4);
    array_push($list5, $now5);
    array_push($list6, $now6);
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="dev1.css">
    <link rel="stylesheet" href="fontawesome-free-5.15.4-web/css/all.css">
    <link rel="stylesheet" href="bootstrap-5.3.1-dist/css/bootstrap.css">
    <link rel="stylesheet" href="mdev1.css">
</head>

<body>
    <div id="container">
        <div class="nav">
            <div class="logoname">admin</div>
            <div class="link">
                <!-- <a href="mainpage1.php" class="navlink">home</a>
                <a href="about1.php" class="navlink">about</a>
                <a href="menu1.php" class="navlink">menu</a>
                <a href="contact1.php" class="navlink">contact</a> -->
                <div class="squlink">


                </div>

            </div>
            <?php foreach($list1 as $key => $all):?>
                <div class="lope" style="width: 80%; height:fit-content; display:flex; flex-direction:column; justify-content: center; align-items: start; border-bottom:1px black solid;">
                    <p class="menutext2">name:<?=$all?></p>
                    <p class="menutext2">email:<?=$list2[$key]?></p>
                    <p class="menutext2">phone:<?=$list3[$key]?></p>
                    <p class="menutext2">address:<?=$list4[$key]?></p>
                    <p class="menutext2">order:<?=$list5[$key]?></p>
                    <p class="menutext2">time:<?=$list6[$key]?></p>
                </div>
            <?php endforeach;?>
        </div>
</body>

</html>