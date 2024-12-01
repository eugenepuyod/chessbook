<?php
require 'Controller/GameController.php';
$game = new GameController();

$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

if(isset($_POST['save'])){
  $game->addGame();
  
}


?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Chess Game</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="css/chessboard-1.0.0.min.css" />
    <link rel="stylesheet" href="css/customstyle.css" />
  </head>

  <body id="playgame">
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
          <h1>Play Chess</h1>
          
          <div class="statuscontainer">
            <ul>
              <li>
                <label>Status:</label>
                <div id="status" class="fontTran"></div>
              </li>
              <li>
                <label>Won:</label>
                <div id="colorWon" class="fontTran"></div>
              </li>
              <li>
                <label>Variantion:</label>
              </li>
            </ul>
          </div>

          <div class="moveVariation">
            <div id="pgn" class="fontTran"></div>
          </div>

          <div class="formcontainer">
            <form action="bookgame.php" method="POST">
              <input type="hidden" id="gameName" name="gameName" value="Played">
              <input type="hidden" id="description" name="description" value="Played">
              <input type="hidden" id="colorWonId" name="colorWon">
              <input type="hidden" id="book" name="book" value="0">
              <input type="hidden" id="play" name="play" value="1">
              <input type="hidden" id="redirect" name="redirect" value="<?=$actual_link?>">
              <input type="hidden" id="variantionId" name="variantionId">
              <input type="hidden" id="moveIdId" name="moveId">
              <input type="hidden" id="moveSourceId" name="moveSource">

              <label style="display: none">FEN:</label>
              <div id="fen" style="display: none"></div>
              <label class="dspln">Move Id:</label>
              <div id="moveId" class="dspln"></div>
              <label class="dspln">Move Source:</label>
              <div id="moveSource" class="dspln"></div>
              
              <button id="save" class="btn btngreen dspln" name="save" type="submit">Save</button>

            </form>
          </div>
          <div class="clearB"></div>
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
    <script src="js/main.js"></script>
    
  </body>
</html>
