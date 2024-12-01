<?php
require 'Model/GameModel.php';

class GameController{
    private $game;

    public function __construct()
    {
        $this->game = new GameModel();
    }

    public function allGames(){
        
        return $this->game->allGames();
    }

    public function addGame(){
        return $this->game->addGame();
    }

    public function getGames(){
        return $this->game->getGames();
    }

    public function getMoves(){
        return $this->game->getMoves();
    }

    public function bookGames(){
        return $this->game->bookGames();
    }

    public function bookGamesWhite(){
        return $this->game->bookGamesWhite();
    }

    public function bookGamesBlack(){
        return $this->game->bookGamesBlack();
    }

    public function bookGamesRWhite(){
        return $this->game->bookGamesRWhite();
    }

    public function bookGamesRBlack(){
        return $this->game->bookGamesRBlack();
    }

    public function playGames(){
        return $this->game->playGames();
    }

    public function whiteWon(){
        return $this->game->whiteWon();
    }

    public function blackWon(){
        return $this->game->blackWon();
    }

    public function updateGame(){
        return $this->game->updateGame();
    }

    public function playedwhiteWon(){
        return $this->game->playedwhiteWon();
    }

    public function playedblackWon(){
        return $this->game->playedblackWon();
    }

    public function delete(){
        return $this->game->delete();
    }

    public function noMoves($id){
        return $this->game->noMoves($id);
    }

    public function variations(){
        return $this->game->variations();
    }

   

    
}

?>