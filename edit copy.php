<?php
require 'Controller/GameController.php';
$game = new GameController();

$gameid = "";
$gamename = "";
$gamedescription = "";
$referrer = "";

foreach($game->getGames() as $listgame){
    $gameid = $listgame['id'];
    $gamename = $listgame['name'];
    $gamedescription = $listgame['description'];
}

if(isset($_GET['referrer'])){
  $referrer = $_GET['referrer'];
}

if(isset($_POST['update'])){
    if(!empty($_POST['name'])){
      $game->updateGame();
    }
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
  <body id="edit">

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
            <h1>Update Game</h1>
          </div>
          <div class="clearB"></div>
          <div class="listing">
            <form action="edit.php?gameid=<?=$gameid;?>" method="POST">
                <input type="hidden" name='gameid' value="<?=$gameid;?>">
                <input type="hidden" name='referrer' value="<?=$referrer;?>">
                
                <div>
                    <label for="Name">Title</label>
                    <br>
                    <input type="text" class="inputtext" name="name" value="<?=$gamename;?>">
                </div>
                <div>
                    <label for="Description">Description</label>
                    <br>
                     <textarea name="description" id="editdescription"><?=$gamedescription;?></textarea>
                </div>
                <div>    
                    <button class="btn btngreen" name="update" type="submit">Update</button>
                </div>
            </form>
          </div>
        </div>

        <div class="rightNav">
        <h1><?=$gamename?></h1>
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
