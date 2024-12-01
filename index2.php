<?php
require 'Controller/GameController.php';
$game = new GameController();

$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

$explodelink = explode("?", $actual_link);
if(isset($_GET['book'])){
  //var_dump($explodelink[1]);
}


if(isset($_POST['delete'])){
  $game->delete();
}

?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Chess Game</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="css/customstyle.css" />

  </head>
  <body id="home">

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
        <div id="emptyBoard">
          <div class="listingTitle">
            <ul>
              <li>Name</li>
              <li>No.moves</li>
              <?php 
                if(isset($_GET['book'])){
                  echo '
                  <li><a href="'.$explodelink[0].'?book=1&rwhite=1">W Resign</a></li>
                  <li><a href="'.$explodelink[0].'?book=1&rblack=1">B Resign</a></li>
                  <li><a href="'.$explodelink[0].'?book=1&white=1">White</a></li>
                  <li><a href="'.$explodelink[0].'?book=1&black=1">Black</a></li>
                  ';
                }else{
                  echo '
                  <li>W Resign</li>
                  <li>B Resign</li>
                  <li>White</li>
                  <li>Black</li>
                  ';
                }
              ?>
              <li>Action</li>
            </ul>
          </div>
          <div class="clearB"></div>
          <div class="listing">
          <ul>
            <?php 
              if(isset($_GET['book'])){
                $index = 0;

                if(isset($_GET['book']) && isset($_GET['white'])){
                  foreach($game->bookGamesWhite() as $listgame){
                    $index++;
                    echo "<li>
                      <span class='listname fontTran'>".$index.". <a href='details.php?gameid=".$listgame['id']."'>".$listgame['name']."</a></span>
                      <span class='listwhite fontTran'>".$game->noMoves($listgame['id'])."</span>
                      <span class='listwhite fontTran'>".$listgame['rwhite']."</span>
                      <span class='listblack fontTran'>".$listgame['rblack']."</></span>
                      <span class='listwhite fontTran'>".$listgame['white']."</span>
                      <span class='listblack fontTran'>".$listgame['black']."</></span>
                      <span class='fontTran actions'><a href='edit.php?gameid=".$listgame['id']."&referrer=book'>Edit</a>
                      
                      <form action='index.php?play=1' method='POST' style='display:inline'>
                        <input type='hidden' name='id' value='".$listgame['id']."'>
                        <button type='submit' name='delete' class='btn btnred dspln'>Delete</button>
                      </form>
                      
                      </span>
                    </li>";
                  }
                }
                else if(isset($_GET['book']) && isset($_GET['black'])){
                  foreach($game->bookGamesBlack() as $listgame){
                    $index++;
                    echo "<li>
                      <span class='listname fontTran'>".$index.". <a href='details.php?gameid=".$listgame['id']."'>".$listgame['name']."</a></span>
                      <span class='listwhite fontTran'>".$game->noMoves($listgame['id'])."</span>
                      <span class='listwhite fontTran'>".$listgame['rwhite']."</span>
                      <span class='listblack fontTran'>".$listgame['rblack']."</></span>
                      <span class='listwhite fontTran'>".$listgame['white']."</span>
                      <span class='listblack fontTran'>".$listgame['black']."</></span>
                      <span class='fontTran actions'><a href='edit.php?gameid=".$listgame['id']."&referrer=book'>Edit</a>
                      
                      <form action='index.php?play=1' method='POST' style='display:inline'>
                        <input type='hidden' name='id' value='".$listgame['id']."'>
                        <button type='submit' name='delete' class='btn btnred dspln'>Delete</button>
                      </form>
                      
                      </span>
                    </li>";
                  }
                }
                else if(isset($_GET['book']) && isset($_GET['rwhite'])){
                  foreach($game->bookGamesRWhite() as $listgame){
                    $index++;
                    echo "<li>
                      <span class='listname fontTran'>".$index.". <a href='details.php?gameid=".$listgame['id']."'>".$listgame['name']."</a></span>
                      <span class='listwhite fontTran'>".$game->noMoves($listgame['id'])."</span>
                      <span class='listwhite fontTran'>".$listgame['rwhite']."</span>
                      <span class='listblack fontTran'>".$listgame['rblack']."</></span>
                      <span class='listwhite fontTran'>".$listgame['white']."</span>
                      <span class='listblack fontTran'>".$listgame['black']."</></span>
                      <span class='fontTran actions'><a href='edit.php?gameid=".$listgame['id']."&referrer=book'>Edit</a>
                      
                      <form action='index.php?play=1' method='POST' style='display:inline'>
                        <input type='hidden' name='id' value='".$listgame['id']."'>
                        <button type='submit' name='delete' class='btn btnred dspln'>Delete</button>
                      </form>
                      
                      </span>
                    </li>";
                  }
                }
                else if(isset($_GET['book']) && isset($_GET['rblack'])){
                  foreach($game->bookGamesRBlack() as $listgame){
                    $index++;
                    echo "<li>
                      <span class='listname fontTran'>".$index.". <a href='details.php?gameid=".$listgame['id']."'>".$listgame['name']."</a></span>
                      <span class='listwhite fontTran'>".$game->noMoves($listgame['id'])."</span>
                      <span class='listwhite fontTran'>".$listgame['rwhite']."</span>
                      <span class='listblack fontTran'>".$listgame['rblack']."</></span>
                      <span class='listwhite fontTran'>".$listgame['white']."</span>
                      <span class='listblack fontTran'>".$listgame['black']."</></span>
                      <span class='fontTran actions'><a href='edit.php?gameid=".$listgame['id']."&referrer=book'>Edit</a>
                      
                      <form action='index.php?play=1' method='POST' style='display:inline'>
                        <input type='hidden' name='id' value='".$listgame['id']."'>
                        <button type='submit' name='delete' class='btn btnred dspln'>Delete</button>
                      </form>
                      
                      </span>
                    </li>";
                  }
                }
                else{

                foreach($game->bookGames() as $listgame){
                  $index++;
                  echo "<li>
                    <span class='listname fontTran'>".$index.". <a href='details.php?gameid=".$listgame['id']."'>".$listgame['name']."</a></span>
                    <span class='listwhite fontTran'>".$game->noMoves($listgame['id'])."</span>
                    <span class='listwhite fontTran'>".$listgame['rwhite']."</span>
                    <span class='listblack fontTran'>".$listgame['rblack']."</></span>
                    <span class='listwhite fontTran'>".$listgame['white']."</span>
                    <span class='listblack fontTran'>".$listgame['black']."</></span>
                    <span class='fontTran actions'><a href='edit.php?gameid=".$listgame['id']."&referrer=book'>Edit</a>
                    
                    <form action='index.php?play=1' method='POST' style='display:inline'>
                      <input type='hidden' name='id' value='".$listgame['id']."'>
                      <button type='submit' name='delete' class='btn btnred dspln'>Delete</button>
                    </form>
                    
                    </span>
                  </li>";
                }
              }
              }elseif(isset($_GET['play'])){
                $index = 0;
                foreach($game->playGames() as $listgame){
                  $index++;
                  echo "<li>
                    <span class='listname fontTran'>".$index.". <a href='details.php?gameid=".$listgame['id']."'>".$listgame['name']."</a></span>
                    <span class='listwhite fontTran'>".$game->noMoves($listgame['id'])."</span>
                    <span class='listwhite fontTran'>".$listgame['rwhite']."</span>
                    <span class='listblack fontTran'>".$listgame['rblack']."</></span>
                    <span class='listwhite fontTran'>".$listgame['white']."</span>
                    <span class='listblack fontTran'>".$listgame['black']."</></span>
                    <span class='fontTran actions'><a href='edit.php?gameid=".$listgame['id']."&referrer=play'>Edit</a>
                    
                    
                    <form action='index.php?play=1' method='POST' style='display:inline'>
                      <input type='hidden' name='id' value='".$listgame['id']."'>
                      <button type='submit' name='delete' class='btn btnred'>Delete</button>
                    </form>
                    
                    </span>
                  </li>";
                }
              }
              elseif(isset($_GET['white'])){
                $index = 0;
                foreach($game->whiteWon() as $listgame){
                  $index++;
                  echo "<li>
                    <span class='listname fontTran'>".$index.". <a href='details.php?gameid=".$listgame['id']."'>".$listgame['name']."</a></span>
                    <span class='listwhite fontTran'>".$game->noMoves($listgame['id'])."</span>
                    <span class='listwhite fontTran'>".$listgame['rwhite']."</span>
                    <span class='listblack fontTran'>".$listgame['rblack']."</></span>
                    <span class='listwhite fontTran'>".$listgame['white']."</span>
                    <span class='listblack fontTran'>".$listgame['black']."</></span>
                    <span class='fontTran actions'><a href='edit.php?gameid=".$listgame['id']."&referrer=white'>Edit</a></span>
                  </li>";
                }
              }
              elseif(isset($_GET['black'])){
                $index = 0;
                foreach($game->blackWon() as $listgame){
                  $index++;
                  echo "<li>
                    <span class='listname fontTran'>".$index.". <a href='details.php?gameid=".$listgame['id']."'>".$listgame['name']."</a></span>
                    <span class='listwhite fontTran'>".$game->noMoves($listgame['id'])."</span>
                    <span class='listwhite fontTran'>".$listgame['rwhite']."</span>
                    <span class='listblack fontTran'>".$listgame['rblack']."</></span>
                    <span class='listwhite fontTran'>".$listgame['white']."</span>
                    <span class='listblack fontTran'>".$listgame['black']."</></span>
                    <span class='fontTran actions'><a href='edit.php?gameid=".$listgame['id']."&referrer=black'>Edit</a></span>
                  </li>";
                }
              }
              elseif(isset($_GET['playedwhite'])){
                $index = 0;
                foreach($game->playedwhiteWon() as $listgame){
                  $index++;
                  echo "<li>
                    <span class='listname fontTran'>".$index.". <a href='details.php?gameid=".$listgame['id']."'>".$listgame['name']."</a></span>
                    <span class='listwhite fontTran'>".$game->noMoves($listgame['id'])."</span>
                    <span class='listwhite fontTran'>".$listgame['rwhite']."</span>
                    <span class='listblack fontTran'>".$listgame['rblack']."</></span>
                    <span class='listwhite fontTran'>".$listgame['white']."</span>
                    <span class='listblack fontTran'>".$listgame['black']."</></span>
                    <span class='fontTran actions'><a href='edit.php?gameid=".$listgame['id']."&referrer=playedwhite'>Edit</a></span>
                  </li>";
                }
              }
              elseif(isset($_GET['playedblack'])){
                $index = 0;
                foreach($game->playedblackWon() as $listgame){
                  $index++;
                  echo "<li>
                    <span class='listname fontTran'>".$index.". <a href='details.php?gameid=".$listgame['id']."'>".$listgame['name']."</a></span>
                    <span class='listwhite fontTran'>".$game->noMoves($listgame['id'])."</span>
                    <span class='listwhite fontTran'>".$listgame['rwhite']."</span>
                    <span class='listblack fontTran'>".$listgame['rblack']."</></span>
                    <span class='listwhite fontTran'>".$listgame['white']."</span>
                    <span class='listblack fontTran'>".$listgame['black']."</></span>
                    <span class='fontTran actions'><a href='edit.php?gameid=".$listgame['id']."&referrer=playedblack'>Edit</a></span>
                  </li>";
                }
              }else{
                $index = 0;
                foreach($game->allGames() as $listgame){
                  $index++;
                  echo "<li>
                    <span class='listname fontTran'>".$index.". <a href='details.php?gameid=".$listgame['id']."'>".$listgame['name']."</a></span>
                    <span class='listwhite fontTran'>".$game->noMoves($listgame['id'])."</span>
                    <span class='listwhite fontTran'>".$listgame['rwhite']."</span>
                    <span class='listblack fontTran'>".$listgame['rblack']."</></span>
                    <span class='listwhite fontTran'>".$listgame['white']."</span>
                    <span class='listblack fontTran'>".$listgame['black']."</></span>
                    <span class='fontTran actions'><a href='edit.php?gameid=".$listgame['id']."&referrer=all'>Edit</a></span>
                  </li>";
                }
            }
            ?>
          </ul>
          </div>
        </div>

        <div class="rightNav">
        <h1>Home</h1>
        <div class="statuscontainer">
            <ul>
            <li>
                <label>Recently Added:</label>
                <div class="fontTran"></div>
            </li>
            <li>
                <label>Booked:</label>
                <div class="fontTran"></div>
            </li>
            <li>
                <label>Played:</label>
            </li>
            </ul>
            
        </div>

        <div class="moveVariation">
            <div class="fontTran"><!-- <div class="variationhere">variation here ....</div> --></div>
        </div>

        <div class="clearB"></div>
        <button id="playchess" class="btn btngreen">Play Chess</button>
        <div class="buttons">
            <div class="button">
            <button id="bookgame" class="btn btngray left">Booked Game</button>
            <button id="playedgame" class="btn btngray right">Played Game</button>
            </div>
        </div>
      </div>
      </div>
    </div>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script>
      $("#playchess").on("click", function () {
        window.location.href = "playgame.php";
      });

      $("#bookgame").on("click", function () {
        window.location.href = "index.php?book=1";
      });
      $("#playedgame").on("click", function () {
        window.location.href = "index.php?play=1";
      });
    </script>
  </body>
</html>
