<?php 
  $title = "Favorite Game";
  $fav = "My two Favorite Games";
  $game = "Elden Ring - Shadow of the Erdtree";
  $des = "This is my favorite game, but I can't beat it... Lol";
  $game2 = "Jazzpunk";
  $des2 = "This is also my favorite game and I would love to play it again like the first time."
?>

<html>

<head>
    <title><?php echo $title; ?></title>
</head>
    
<body>
    <h1><?php echo $fav; ?></h1>

    <p>

    <p1>1. <?php echo $game; ?></p1>
    <p>
    <img src = "image/elden.jpg">
    <p>
    <p3><?php echo $des; ?></p3>

    <p>
    <p>

    <p3>2. <?php echo $game2; ?></p3>
    <p>
    <img src = "image/jazzpunk.jpg">
    <p>
    <p3><?php echo $des2; ?></p3>
    
    <p>

    <hr>
  <table>

  <tr>
    <th> Rank </th>
    <th> Game </th>
    <th> Genre </th>
  </tr>

  <tr>
    <th> 1 </th>
    <th> Elden Ring </th>
    <th> RPG </th>
  </tr>

  <tr>
    <th> 2 </th>
    <th> Jazzpunk </th>
    <th> Comedy Puzzle </th>
</tr>

</table>

<ul>
    <li> Elden Ring </li>
    <li> Jazzpunk </li>
</ul>

<ol>
    <li> Elden Ring </li>
    <li> Jazzpunk </li>
</ol>

<p>

<hr>

<a href = "index.php"> return to homepage </a>

</body>

</html>