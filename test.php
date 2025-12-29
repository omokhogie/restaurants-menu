<?php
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

foreach ($foods as $key => $food) {
    echo "<a href='test.php?selected={$key}'>" . $key . "<br>" . "</a>";
    // print_r($food) ;

}
$select = $_GET["selected"] ??"";
if (empty($select)) {
    $one = $foods["Nigerian"];
    // print_r($one);
    foreach ($one as $key1 => $food1) {
        echo $key1 . "<br>";
        foreach ($food1 as $key2 => $food2) {
            echo $food2 . "<br>";
        }
    }
} else {
    $one = $foods[$select];
    // print_r($one);
    foreach ($one as $key1 => $food1) {
        echo $key1. "<br>";
        echo $food1[0] . "<br>";
        echo "<img src='$food1[0]' alt=''>";
        foreach ($food1 as $key2 => $food2) {
            echo $food2 . "<br>";
        }
    }
}

// echo $_GET["select"];
