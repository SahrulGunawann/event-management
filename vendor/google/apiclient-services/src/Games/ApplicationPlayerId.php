<?php


namespace Google\Service\Games;

class ApplicationPlayerId extends \Google\Model
{
  
  public $applicationId;
  
  public $playerId;

  
  public function setApplicationId($applicationId)
  {
    $this->applicationId = $applicationId;
  }
  
  public function getApplicationId()
  {
    return $this->applicationId;
  }
  
  public function setPlayerId($playerId)
  {
    $this->playerId = $playerId;
  }
  
  public function getPlayerId()
  {
    return $this->playerId;
  }
}


class_alias(ApplicationPlayerId::class, 'Google_Service_Games_ApplicationPlayerId');
