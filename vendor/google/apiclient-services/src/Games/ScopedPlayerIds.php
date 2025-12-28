<?php


namespace Google\Service\Games;

class ScopedPlayerIds extends \Google\Model
{
  
  public $developerPlayerKey;
  
  public $gamePlayerId;

  
  public function setDeveloperPlayerKey($developerPlayerKey)
  {
    $this->developerPlayerKey = $developerPlayerKey;
  }
  
  public function getDeveloperPlayerKey()
  {
    return $this->developerPlayerKey;
  }
  
  public function setGamePlayerId($gamePlayerId)
  {
    $this->gamePlayerId = $gamePlayerId;
  }
  
  public function getGamePlayerId()
  {
    return $this->gamePlayerId;
  }
}


class_alias(ScopedPlayerIds::class, 'Google_Service_Games_ScopedPlayerIds');
