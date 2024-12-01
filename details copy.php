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
    <title><?=$title;?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="css/chessboard-1.0.0.min.css" />
    <link rel="stylesheet" href="css/customstyle.css" />
  </head>

  <body id="details">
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
                          <div class="moveVariation">
                            <div class="fontTranvariate">
                            <?Php
                                  if(isset($_GET['gameid'])){
                                    $index = 0;
                                    $variation = "";
                                    $countVariation = count($game->variations());
                                    for($i = 0; $i < $countVariation; $i++){
                                      if($i % 2 == 0){
                                        $index++;
                                        $variation .= '<span class="index">'.$index.'.</span> ';
                                      }
                                      if($i % 2 == 0){
                                        $variation .= '<span class="variate">'.$game->variations()[$i]['variantion']. '</span> ';
                                      }else{
                                        $variation .= '<span class="variate">'.$game->variations()[$i]['variantion']. '</span> ';
                                      }
                                    }
                                    echo $variation;
                                  };
                                  ?>
                            </div>
                          </div>
                      </li>
                    </ul>
                    
                </div>
                <div class="clearB"></div>
                <button id="play" class="btn btngreen">Play</button>
                <div class="buttons">
                    <div class="button">
                      <button id="btnstart" class="btn btngray left">Start Position</button>
                      <button id="btnflip" class="btn btngray right">Flip Position</button>
                    </div>
                    <div class="clear"></div>
                    <div class="button">
                      <button id="pause" class="btn btngray left">Pause</button>
                      <button id="resume" class="btn btngray right dspln">Resume</button>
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
      

      var pause = false;
      $("#play").on("click", function () {
        (async () => {
          for (let i = 0; i < variantion.length; i++) {
            while (pause) {
              await new Promise((res) => setTimeout(res, 500));
              console.log("waiting");
            }
            await new Promise((res) => setTimeout(res, 1000));
            if (variantion[i][1]) {
              board.move(variantion[i][0], variantion[i][1]);
            } else {
              board.move(variantion[i][0]);
            }
          }
        })();
        $("#play").addClass('dspln');
      });

      jQuery("#pause").on("click", function () {
        jQuery(this).addClass('dspln').stop();
        jQuery("#resume").removeClass('dspln').stop();
        pause = true;
      });
      jQuery("#resume").on("click", function () {
        jQuery(this).addClass('dspln').stop();
        jQuery("#pause").removeClass('dspln').stop();
        pause = false;
      });

    
    </script>
  </body>
</html>
