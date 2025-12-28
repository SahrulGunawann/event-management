<?php


namespace Google\Service\Games;

class AchievementRevealResponse extends \Google\Model
{
  
  public const CURRENT_STATE_REVEALED = 'REVEALED';
  
  public const CURRENT_STATE_UNLOCKED = 'UNLOCKED';
  
  public $currentState;
  
  public $kind;

  
  public function setCurrentState($currentState)
  {
    $this->currentState = $currentState;
  }
  
  public function getCurrentState()
  {
    return $this->currentState;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(AchievementRevealResponse::class, 'Google_Service_Games_AchievementRevealResponse');
