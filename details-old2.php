<?php
require 'Controller/GameController.php';
$game = new GameController();

$title = "";
$description = "";
$rwhite = 0;
$rblack = 0;
$white = 0;
$black = 0;
$status = "";

foreach($game->getGames() as $list){
  $title = $list['name'];
  $description = $list['description'];
  $rwhite = $list['rwhite'];
  $rblack = $list['rblack'];
  $white = $list['white'];
  $black = $list['black'];
}

if($white){
  $status = "White Won";
}elseif($black){
  $status = "Black Won";
}elseif($rwhite){
  $status = "White resign";
}elseif($rblack){
  $status = "Black resign";
}else{
  $status = "";
}


if(isset($_GET['gameid'])){
    echo "<script>
        var variantion = [
        ";
            foreach($game->getMoves() as $listgame){
                $moves = $listgame['movesource'];
                $movesexplode = explode(", ", $moves);
                if(isset($movesexplode[1])){
                    
                    echo "['".$movesexplode[0]."'".",'".$movesexplode[1]."'],";
                }else{
                    echo "['".$moves."'],";
                }
            }
        echo "
        ];
    </script>";
}
?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>chess</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="css/chessboard-1.0.0.min.css" />
    <link rel="stylesheet" href="css/customstyle.css" />
  </head>

  <body>
    <div class="main">
    <div class="leftNav">
          <h1>Chess Book</h1>
          <ul>
            <li><a href="index.php?play=1">Home</a></li>
          </ul>
          <ul>
              <li><a href="index.php?play=1">Played</a></li>
              <li><a href="index.php?playedwhite=1">White</a></li>
              <li><a href="index.php?playedblack=1">Black</a></li>
          </ul>
          <ul>
              <li><a href="index.php?book=1">Booked</a></li>
              <li><a href="index.php?white=1">White</a></li>
              <li><a href="index.php?black=1">Black</a></li>
          </ul>
          <ul>
            <li><a href="index.php">All Played</a></li>
          </ul>
          <ul>
            <li><a href="playgame.php">Play Chess</a></li>
            <li><a href="bookgame.php">Add Book Game</a></li>
          </ul>
      </div>

        <div class="mainBoard">
            <div id="myBoard" style="width: 55%"></div>
            <div class="rightNav">
                <h1><?= $title;?></h1>
                <div class="descripton">
                  <?=$description;?>
                </div>
                <br>
                <div class="statuscontainer">
                    <ul>
                      <li>
                          <label>Status:</label>
                          <div class="fontTran"><?=$status;?></div>
                      </li>
                      
                      <li>
                          <label>Variations:</label>
                      </li>
                    </ul>
                    
                </div>

                <div class="moveVariation">
                    <div class="fontTran"><!-- <div class="variationhere">variation here ....</div> --></div>
                </div>

                <div class="clearB"></div>
                <button id="play" class="btn btngreen">Play</button>
                <div class="buttons">
                    <div class="button">
                    <button id="btnstart" class="btn btngray left">Start Position</button>
                    <button id="btnflip" class="btn btngray right">Flip Position</button>
                    </div>
                </div>

                
            </div>
        </div>
    </div>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/chessboard-1.0.0.min.js"></script>
    <script src="js/chess-0.10.2.min.js"></script>

    <script>
      var board = null;
      var game = new Chess();
      board = Chessboard("myBoard", "start");
    </script>

    <script>
      $("#btnstart").on("click", function () {
        board.start;
        window.location.href = "details.php?gameid=<?=$_GET['gameid']?>";
      });

      $("#btnflip").on("click", board.flip);
      
      $("#play").on("click", function () {
        for (let i = 0; i < variantion.length; i++) {
          setTimeout(function timer() {
            if (variantion[i][1]) {
              board.move(variantion[i][0], variantion[i][1]);
            } else {
              board.move(variantion[i][0]);
            }
          }, i * 1000);
        }
        $("#play").addClass('dspln');
      });
    </script>
  </body>
</html>
