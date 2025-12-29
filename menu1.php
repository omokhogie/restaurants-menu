<?php
session_start();
$foods = [
    "Nigerian" => [
        "Jollof Rice" => ["image/JollofRice.jpeg", 2500],
        "Fried Rice" => ["image/friedrice.jpeg", 2000],
        "Egusi Soup" => ["image/Egusi Soup.jpeg", 3000],
        "Suya" => ["image/suya.jpeg", 1000],
        "Moi Moi" => ["image/moimoi.jpeg", 1000],
        "Banga Soup" => ["image/Egusi Soup.jpeg", 3000],

    ],
    "western" => [
        "Pizza" => ["image/pizza.jpeg", 5000],
        "Steak" => ["image/steak.jpeg", 7000],
        "Hamburgers" => ["image/hamburgers.jpeg", 2000],
        "Fried Chicken" => ["image/friedchicken.jpeg", 4000],
        "Fish and Chips" => ["image/fishandchips.jpeg", 3000],
        "Pasta" => ["image/pasta.jpeg", 2500],
    ],

    "Asia" => [
        "Sushi" => ["image/sushi.jpeg", 5000],
        "Dim Sum" => ["image/dimsum.jpeg", 3000],
        "Spring Rolls" => ["image/springrolls.jpeg", 2000],
        "Pad Thai" => ["image/padthai.jpeg", 4000],
        "Ramen" => ["image/ramen.jpeg", 2500],
        "Pho" => ["image/pho.jpeg", 3000],
    ],
    "Drinks" => [
        "coke" => ["image/coke.jpeg", 500],
        "fanta" => ["image/fanta.jpeg", 500],
        "sprite" => ["image/sprite.jpeg", 500],
        "pepsi" => ["image/pepsi.jpeg", 500],
        "water" => ["image/water.jpeg", 300],
        "redbull" => ["image/redbull.jpeg", 1000],
    ],
    "Snacks" => [
        "shawarma" => ["image/shawarma.jpeg", 2000],
        "puffpuff" => ["image/puffpuff.jpeg", 1000],
        "chin chin" => ["image/chinchin.jpeg", 1000],
        "samosa" => ["image/samosa.jpeg", 1000],
        "meatpie" => ["image/meatpie.jpeg", 1000],
        "springrolls" => ["image/springrolls.jpeg", 1000],
    ]
];
$select = $_GET["selected"] ?? "";
$listimage = [];
$listname = [];
$listfood = [];
if (empty($select)) {
    $one = $foods["Nigerian"];
    foreach ($one as $key1 => $food1) {
        // echo $key1 . "<br>";
        $image = $food1[0];
        $name = $food1[1];
        $kill = $key1;
        array_push($listfood, $kill);
        array_push($listimage, $image);
        array_push($listname, $name);
    }
} else {
    $one = $foods[$select];
    // print_r($one);

    foreach ($one as $key1 => $food1) {
        // echo $key1. "<br>";
        $image = $food1[0];
        $name = $food1[1];
        $kill = $key1;
        array_push($listimage, $image);
        array_push($listname, $name);
        array_push($listfood, $kill);
        // echo "<img src='$food1[0]' alt=''>";
    }
}
$connetion = pg_connect("host=localhost dbname=food user=postgres password='velocity 9'");
if ($connetion) {
};
$_SESSION["food"] = $listfood;
$_SESSION["image"] = $listimage;
$_SESSION["name"] = $listname;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $food = $_POST["food"];
    if (empty($phone) || empty($address) || empty($food)) {
        $error="there must be input for phonrnumber,address,what you want to order";
    } else {
        $select = 'INSERT INTO book(name,email,phone,address,food, time) VALUES ($1,$2,$3,$4,$5,$6)';
        $req = pg_query_params($connetion, $select, array($name, $email, $phone, $address, $food, date("Y-m-d H:i:s")));
        if($req){
           $error= "sussfully order";
        }
    }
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
        <!-- the nav start -->
        <div class="nav">
            <div class="logoname">p-food</div>
            <div class="link">
                <!-- <a href="mainpage1.php" class="navlink">home</a>
                <a href="about1.php" class="navlink">about</a>
                <a href="menu1.php" class="navlink">menu</a>
                <a href="contact1.php" class="navlink">contact</a> -->
                <div class="squlink">
                    <a href="menu.php" class="navlink1">home</a>

                </div>

            </div>
            <div class="toggle">
                <i class="fa fa-align-justify" aria-hidden="true"></i>
                <div class="tlink" style="display: none;">
                    <a href="mainpage1.php" class="tnavlink">home</a>
                    <a href="about1.php" class="tnavlink">about</a>
                    <a href="menu1.php" class="tnavlink">menu</a>
                    <a href="contact1.php" class="tnavlink">contact</a>
                    <a href="book1.php" class="tnavlink"> booktable</a>

                </div>
            </div>
        </div>
        <!-- the nav end -->
        <!-- the about banner start-->
        <div class="aboutbanner">
            <div class="aboutdark">
                <h2 class="about1">Food Menu</h2>
            </div>
        </div>
        <!-- the about banner end-->
        <!-- popular food start -->
        <div class="menufood">
            <div class="mhead">
                <p class="mtitle">food menu</p>
            </div>
            <div class="mhead">
                <?php
                foreach ($foods as $key => $food): ?>
                    <a href="menu1.php?selected=<?php echo $key; ?>" class="link100000"><?php echo $key; ?></a>
                <?php endforeach; ?>
            </div>

            <div class="mbody">
                <!-- ............... -->
                    <p><?=$error ??""?></p>
                <div class="mfood">
                    <!-- .......... -->
                    <div class="menu0">
                        <div class="pic7"><img src="<?php echo $_SESSION["image"][0] ?>" alt="pic" class="menupic"></div>
                        <div class="menutext">
                            <div class="ep">
                                <div class="u">
                                    <h5 class="menutitle"><?php echo $_SESSION["food"][0] ?></h5>
                                </div>
                                <div class="price0">
                                    <h5 class="price">₦<?php echo $_SESSION["name"][0] ?></h5>
                                </div>
                            </div>
                            <hr>
                            <p class="menutext2">enjoy</p>
                        </div>
                    </div>
                    <!-- ........end........ -->
                    <!-- .......... -->
                    <div class="menu0">
                        <div class="pic7"><img src="<?php echo $_SESSION["image"][1] ?>" alt="pic" class="menupic"></div>
                        <div class="menutext">
                            <div class="ep">
                                <div class="u">
                                    <h5 class="menutitle"><?php echo $_SESSION["food"][1] ?></h5>
                                </div>
                                <div class="price0">
                                    <h5 class="price">₦<?php echo $_SESSION["name"][1] ?></h5>
                                </div>
                            </div>
                            <hr>
                            <p class="menutext2"> enjoy</p>
                        </div>
                    </div>
                    <!-- ........end........ -->
                    <!-- .......... -->
                    <div class="menu0">
                        <div class="pic7"><img src="<?php echo $_SESSION["image"][2] ?>" alt="pic" class="menupic"></div>
                        <div class="menutext">
                            <div class="ep">
                                <div class="u">
                                    <h5 class="menutitle"><?php echo $_SESSION["food"][2] ?></h5>
                                </div>
                                <div class="price0">
                                    <h5 class="price">₦<?php echo $_SESSION["name"][2] ?></h5>
                                </div>
                            </div>
                            <hr>
                            <p class="menutext2">enjoy</p>
                        </div>
                    </div>
                    <!-- ........end........ -->

                </div>
                <!-- ................ -->
                <div class="mfood">
                    <!-- .......... -->
                    <div class="menu0">
                        <div class="pic7"><img src="<?php echo $_SESSION["image"][3] ?>" alt="pic" class="menupic"></div>
                        <div class="menutext">
                            <div class="ep">
                                <div class="u">
                                    <h5 class="menutitle"><?php echo $_SESSION["food"][3] ?></h5>
                                </div>
                                <div class="price0">
                                    <h5 class="price">₦<?php echo $_SESSION["name"][3] ?></h5>
                                </div>
                            </div>
                            <hr>
                            <p class="menutext2">enjoy</p>
                        </div>
                    </div>
                    <!-- ........end........ -->
                    <!-- .......... -->
                    <div class="menu0">
                        <div class="pic7"><img src="<?php echo $_SESSION["image"][4] ?>" alt="pic" class="menupic"></div>
                        <div class="menutext">
                            <div class="ep">
                                <div class="u">
                                    <h5 class="menutitle"><?php echo $_SESSION["food"][4] ?></h5>
                                </div>
                                <div class="price0">
                                    <h5 class="price">₦<?php echo $_SESSION["name"][4] ?></h5>
                                </div>
                            </div>
                            <hr>
                            <p class="menutext2">enjoy</p>
                        </div>
                    </div>
                    <!-- ........end........ -->
                    <!-- .......... -->
                    <div class="menu0">
                        <div class="pic7"><img src="<?php echo $_SESSION["image"][5] ?>" alt="pic" class="menupic"></div>
                        <div class="menutext">
                            <div class="ep">
                                <div class="u">
                                    <h5 class="menutitle"><?php echo $_SESSION["food"][5] ?></h5>
                                </div>
                                <div class="price0">
                                    <h5 class="price">₦<?php echo $_SESSION["name"][5] ?></h5>
                                </div>
                            </div>
                            <hr>
                            <p class="menutext2">enjoy</p>
                        </div>
                    </div>
                    <!-- ........end........ -->

                </div>
            </div>

        </div>
        <!-- popular food end -->
        <div class="dark1" style="margin-top: 0px; height:400px;">
            <div class="nothing"></div>
            <div class="input">
                <div class="header">
                    <p class="title100">order</p>
                    <h2 class="tt">what will you like to eat</h2>
                </div>
                <form action method="post" class="form">
                    <div class="first">
                        <input type="text" name="name" class="name" placeholder="fullname">
                        <input type="email" name="email" id class="name" placeholder="email">
                    </div>
                    <div class="first">
                        <input type="text" name="phone" class="name" placeholder="phone">
                        <input type="text" name="address" id class="name" placeholder="address">
                    </div>
                    <div class="last">
                        <textarea name="food" id="name" cols="30" rows="10" placeholder="what do you want to oder"></textarea>
                        <input type="submit" value="submit" id="sen1">
                    </div>
                </form>
            </div>
        </div>
        <!-- end -->
        <div class="end">
            <!-- jjhhh -->
            <div class="quick">
                <div class="blogs">
                    <h5 class="title45">Quick Links</h5>
                    <a href="mainpage1.php" class="yellow1">Home</a>
                    <a href="about1.php" class="quickline">About</a>

                    <a href="menu1.php" class="quickline">Menu</a>
                    <a href="contact1.php" class="quickline">Contact Us
                    </a>

                </div>
                <div class="blogs">
                    <h5 class="title45">Blog</h5>
                    <p class="paragraph30">
                        There are many variations of <br> passages of Lorem Ipsum <br> available, but the majority have <br> suffered
                    </p>
                    <div class="fa">
                        <a href="#"> <i class="fa fa-facebook" aria-hidden="true"></i></a>
                    </div>
                </div>
                <div class="blogs">
                    <h5 class="title45">Newsletter</h5>
                    <form action method="post">
                        <input type="email" name="email1" id="write" placeholder="Enter Your Email">
                        <input type="submit" value="subscribe" id="submi">
                    </form>

                </div>
            </div>
            <!-- yyyyyyy -->
            <div class="copyright">
                <p class="copy1">2024 All Rights Reserved. Design by </p>
                <p class="copy1">Free html Templates Distribution by </p>
                <p class="copy1">ThemeWagon</p>
                <p class="copy">2024 All Rights Reserved. Design by Free html Templates Distribution by <strong>ThemeWagon</strong></p>
            </div>
        </div>
        <!-- end -->
    </div>
    <script src="script1.js"></script>
</body>

</html>