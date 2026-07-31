```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Chess Board</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: #f2f2f2;
        }

        h1 {
            margin-top: 30px;
        }

        .chessboard {
            width: 480px;
            height: 480px;
            margin: 30px auto;
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            border: 5px solid #333;
        }

        .square {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }

        .white {
            background: #f0d9b5;
        }

        .black {
            background: #b58863;
        }
    </style>
</head>

<body>

<h1>PHP Chess Board</h1>

<div class="chessboard">

<?php

$pieces = [
    ['♜','♞','♝','♛','♚','♝','♞','♜'],
    ['♟','♟','♟','♟','♟','♟','♟','♟'],
    ['','','','','','','',''],
    ['','','','','','','',''],
    ['','','','','','','',''],
    ['','','','','','','',''],
    ['♙','♙','♙','♙','♙','♙','♙','♙'],
    ['♖','♘','♗','♕','♔','♗','♘','♖']
];

for ($row = 0; $row < 8; $row++) {
    for ($col = 0; $col < 8; $col++) {

        $color = ($row + $col) % 2 == 0 ? "white" : "black";

        echo "<div class='square $color'>";
        echo $pieces[$row][$col];
        echo "</div>";
    }
}

?>

</div>

<p>Simple Chess Board using PHP and HTML/CSS</p>

</body>
</html>
```
