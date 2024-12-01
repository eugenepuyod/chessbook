<?php
require 'Db/Database.php';

class GameModel{
    private $db;
    private $redirect;
    private $referrer;
    public function __construct()
    {
        $this->db = Database::getInstance()->connect();
        $this->redirect = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        $this->referrer = isset( $_SERVER['HTTP_REFERER'] ) ? $_SERVER['HTTP_REFERER'] :'index.php';
    }

    public function addGame(){
        $sql = 'INSERT INTO game(name, description, rwhite, rblack, white, black, book, play) VALUE(:name, :description, :rwhite, :rblack, :white, :black, :book, :play)';
        $prepare = $this->db->prepare($sql);

        $name = $_POST['gameName'];
        $description = $_POST['description'];
        $white = ($_POST['colorWon'] == "White") ? 1 : 0;
        $black = ($_POST['colorWon'] == "Black") ? 1 : 0;        
        $book = $_POST['book'];
        $play = $_POST['play'];

        $variantionId = $_POST['variantionId'];
        $variantionId = explode(" ",$variantionId);
        $variantionIdmap = array_map("trim",$variantionId);
        $variantionIdfilter = array_values(array_filter($variantionIdmap));

        $rwhite = (count($variantionIdfilter) % 2 == 0) ? 1 : 0;
        $rblack = (count($variantionIdfilter) % 2 != 0) ? 1 : 0;

        $rblack = ($white) ? 0 : $rblack;
        $rwhite = ($black) ? 0 : $rwhite;
        
        $prepare->bindParam(':name', $name);
        $prepare->bindParam(':description', $description);
        $prepare->bindParam(':rwhite', $rwhite);
        $prepare->bindParam(':rblack', $rblack);
        $prepare->bindParam(':white', $white);
        $prepare->bindParam(':black', $black);
        $prepare->bindParam(':book', $book);
        $prepare->bindParam(':play', $play);

        $moveId = $_POST['moveId'];
        $moveId = explode(" ",$moveId);
        $moveIdmap = array_map("trim",$moveId);
        $moveIdfilter = array_values(array_filter($moveIdmap));

        $moveSource = $_POST['moveSource'];
        $moveSource = explode(" ",$moveSource);
        $moveSourcemap = array_map("trim",$moveSource);
        $moveSourcefilter = array_values(array_filter($moveSourcemap));

    
        $redirect = $_POST['redirect'];

        if($prepare->execute()){
            $lastid = $this->db->lastInsertId();
            
            for($i = 0; $i < count($variantionIdfilter); $i++){
                $movessql = 'INSERT INTO moves(gameid, classorid, movesource, variantion) VALUE(:gameid, :classorid, :movesource, :variantion)';
                $moveprepare = $this->db->prepare($movessql);

                $moveprepare->bindParam(':gameid', $lastid);
                $moveprepare->bindParam(':classorid', $moveIdfilter[$i]);
                $moveprepare->bindParam(':movesource', $moveSourcefilter[$i]);
                $moveprepare->bindParam(':variantion', $variantionIdfilter[$i]);

                if($moveprepare->execute()){
                    echo "saved";
                }else{
                    echo "Error ". $moveprepare->errorInfo();
                }
            }
            
            header("Location: ". $redirect);

        }else{
            echo "Error ". $prepare->errorInfo();
        }


    }
    public function allGames(){
        $sql = 'SELECT * FROM game';
        $query = $this->db->query($sql);
        $game = [];

        while($row = $query->fetch(PDO::FETCH_ASSOC)){
            $game[] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'rwhite' => $row['rwhite'],
                'rblack' => $row['rblack'],
                'white' => $row['white'],
                'black' => $row['black'],
                'book' => $row['book'],
                'randomgame' => $row['randomgame'],
                'date' => $row['date'],
            );
        }
        return $game;
    }

    

    public function bookGames(){
        $sql = 'SELECT * FROM game WHERE book = '.$_GET["book"].' ORDER BY name';
        $query = $this->db->query($sql);
        $game = [];

        while($row = $query->fetch(PDO::FETCH_ASSOC)){
            $game[] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'rwhite' => $row['rwhite'],
                'rblack' => $row['rblack'],
                'white' => $row['white'],
                'black' => $row['black'],
                'book' => $row['book'],
                'randomgame' => $row['randomgame'],
                'date' => $row['date'],
            );
        }
        return $game;
    }

    public function bookGamesWhite(){
        $sql = 'SELECT * FROM game WHERE book = '.$_GET["book"].' && white = '.$_GET["white"].' ORDER BY name';
        $query = $this->db->query($sql);
        $game = [];

        while($row = $query->fetch(PDO::FETCH_ASSOC)){
            $game[] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'rwhite' => $row['rwhite'],
                'rblack' => $row['rblack'],
                'white' => $row['white'],
                'black' => $row['black'],
                'book' => $row['book'],
                'randomgame' => $row['randomgame'],
                'date' => $row['date'],
            );
        }
        return $game;
    }

    public function bookGamesBlack(){
        $sql = 'SELECT * FROM game WHERE book = '.$_GET["book"].' && black = '.$_GET["black"].' ORDER BY name';
        $query = $this->db->query($sql);
        $game = [];

        while($row = $query->fetch(PDO::FETCH_ASSOC)){
            $game[] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'rwhite' => $row['rwhite'],
                'rblack' => $row['rblack'],
                'white' => $row['white'],
                'black' => $row['black'],
                'book' => $row['book'],
                'randomgame' => $row['randomgame'],
                'date' => $row['date'],
            );
        }
        return $game;
    }

    public function bookGamesRWhite(){
        $sql = 'SELECT * FROM game WHERE book = '.$_GET["book"].' && rwhite = '.$_GET["rwhite"].' ORDER BY name';
        $query = $this->db->query($sql);
        $game = [];

        while($row = $query->fetch(PDO::FETCH_ASSOC)){
            $game[] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'rwhite' => $row['rwhite'],
                'rblack' => $row['rblack'],
                'white' => $row['white'],
                'black' => $row['black'],
                'book' => $row['book'],
                'randomgame' => $row['randomgame'],
                'date' => $row['date'],
            );
        }
        return $game;
    }

    public function bookGamesRBlack(){
        $sql = 'SELECT * FROM game WHERE book = '.$_GET["book"].' && rblack = '.$_GET["rblack"].' ORDER BY name';
        $query = $this->db->query($sql);
        $game = [];

        while($row = $query->fetch(PDO::FETCH_ASSOC)){
            $game[] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'rwhite' => $row['rwhite'],
                'rblack' => $row['rblack'],
                'white' => $row['white'],
                'black' => $row['black'],
                'book' => $row['book'],
                'randomgame' => $row['randomgame'],
                'date' => $row['date'],
            );
        }
        return $game;
    }

    public function playGames(){
        $sql = 'SELECT * FROM game WHERE play = '.$_GET['play'];
        $query = $this->db->query($sql);
        $game = [];

        while($row = $query->fetch(PDO::FETCH_ASSOC)){
            $game[] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'rwhite' => $row['rwhite'],
                'rblack' => $row['rblack'],
                'white' => $row['white'],
                'black' => $row['black'],
                'book' => $row['book'],
                'randomgame' => $row['randomgame'],
                'date' => $row['date'],
            );
        }
        return $game;
    }

    public function whiteWon(){
        $sql = 'SELECT * FROM game WHERE book = 1 and white = '.$_GET['white'].' or rblack = 1 ORDER BY name';
        $query = $this->db->query($sql);
        $game = [];

        while($row = $query->fetch(PDO::FETCH_ASSOC)){
            $game[] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'rwhite' => $row['rwhite'],
                'rblack' => $row['rblack'],
                'white' => $row['white'],
                'black' => $row['black'],
                'book' => $row['book'],
                'randomgame' => $row['randomgame'],
                'date' => $row['date'],
            );
        }
        return $game;
    }

    public function blackWon(){
        $sql = 'SELECT * FROM game WHERE book = 1 and black = '.$_GET['black'].' or rwhite = 1 ORDER BY name';
        $query = $this->db->query($sql);
        $game = [];

        while($row = $query->fetch(PDO::FETCH_ASSOC)){
            $game[] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'rwhite' => $row['rwhite'],
                'rblack' => $row['rblack'],
                'white' => $row['white'],
                'black' => $row['black'],
                'book' => $row['book'],
                'randomgame' => $row['randomgame'],
                'date' => $row['date'],
            );
        }
        return $game;
    }

    public function playedwhiteWon(){
        $sql = 'SELECT * FROM game WHERE play = 1 and white = '.$_GET['playedwhite'];
        $query = $this->db->query($sql);
        $game = [];

        while($row = $query->fetch(PDO::FETCH_ASSOC)){
            $game[] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'rwhite' => $row['rwhite'],
                'rblack' => $row['rblack'],
                'white' => $row['white'],
                'black' => $row['black'],
                'book' => $row['book'],
                'randomgame' => $row['randomgame'],
                'date' => $row['date'],
            );
        }
        return $game;
    }

    public function playedblackWon(){
        $sql = 'SELECT * FROM game WHERE play = 1 and black = '.$_GET['playedblack'];
        $query = $this->db->query($sql);
        $game = [];

        while($row = $query->fetch(PDO::FETCH_ASSOC)){
            $game[] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'rwhite' => $row['rwhite'],
                'rblack' => $row['rblack'],
                'white' => $row['white'],
                'black' => $row['black'],
                'book' => $row['book'],
                'randomgame' => $row['randomgame'],
                'date' => $row['date'],
            );
        }
        return $game;
    }

    public function getGames(){
        $sql = 'SELECT * FROM game WHERE id = '.$_GET['gameid'];
        $query = $this->db->query($sql);
        $game = [];

        while($row = $query->fetch(PDO::FETCH_ASSOC)){
            $game[] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'rwhite' => $row['rwhite'],
                'rblack' => $row['rblack'],
                'white' => $row['white'],
                'black' => $row['black'],
                'book' => $row['book'],
                'randomgame' => $row['randomgame'],
                'date' => $row['date'],
            );
        }
        return $game;
    }

    public function getMoves(){
        $sql = 'SELECT * FROM moves WHERE gameid = '.$_GET['gameid'];
        $query = $this->db->query($sql);
        $moves = [];

        while($row = $query->fetch(PDO::FETCH_ASSOC)){
            $moves[] = array(
                'id' => $row['id'],
                'gameid' => $row['gameid'],
                'classorid' => $row['classorid'],
                'movesource' => $row['movesource'],
                'variantion' => $row['variantion'],
            );  
        };
        return $moves;
    }
    public function noMoves($id){
        $nomoves = 0;
        $sql = 'SELECT * FROM moves WHERE gameid = '.$id;
        $query = $this->db->query($sql);
        $moves = [];

        while($row = $query->fetch(PDO::FETCH_ASSOC)){
            $moves[] = array(
                'id' => $row['id'],
                'gameid' => $row['gameid'],
                'classorid' => $row['classorid'],
                'movesource' => $row['movesource'],
                'variantion' => $row['variantion'],
            );  
        };
        $nomoves = count($moves) / 2;
        return $nomoves;
    }

    public function variations(){
        $variationMoves = 0;
        $sql = 'SELECT * FROM moves WHERE gameid = '.$_GET['gameid'];
        $query = $this->db->query($sql);
        $moves = [];

        while($row = $query->fetch(PDO::FETCH_ASSOC)){
            $moves[] = array(
                'id' => $row['id'],
                'variantion' => $row['variantion'],
            );  
        };
        return $moves;
    }

    public function updateGame(){
        $sql = 'UPDATE game SET name = :name, description = :description WHERE id = :id';
        $prepare = $this->db->prepare($sql);

        $id = $_POST['gameid'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        
        $referrer = $_POST['referrer'];

        $prepare->bindParam(':id', $id);
        $prepare->bindParam(':name', $name);
        $prepare->bindParam(':description', $description);

        if($prepare->execute()){
            header("Location: index.php?". $referrer."=1");
        }else{
            echo "Error ". $prepare->errorInfo();
        }
    }

    public function delete(){
        $sql = 'DELETE FROM game WHERE id = :id';
        $prepare = $this->db->prepare($sql);

        $id = $_POST['id'];
        $prepare->bindParam(':id', $id);

        if($prepare->execute()){
            $sql = 'DELETE FROM moves WHERE gameid = :id';
            $prepare2 = $this->db->prepare($sql);

            $prepare2->bindParam(':id', $id);

            if($prepare2->execute()){
                header("Location: ".$this->redirect);
            }else{
                echo "Error ". $prepare2->errorInfo();
            }

        }else{
            echo "Error ". $prepare->errorInfo();
        }

    }


}

?>