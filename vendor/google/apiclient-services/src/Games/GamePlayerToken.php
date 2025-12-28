<?php


namespace Google\Service\Games;

class GamePlayerToken extends \Google\Model
{
  
  public $applicationId;
  protected $recallTokenType = RecallToken::class;
  protected $recallTokenDataType = '';

  
  public function setApplicationId($applicationId)
  {
    $this->applicationId = $applicationId;
  }
  
  public function getApplicationId()
  {
    return $this->applicationId;
  }
  
  public function setRecallToken(RecallToken $recallToken)
  {
    $this->recallToken = $recallToken;
  }
  
  public function getRecallToken()
  {
    return $this->recallToken;
  }
}


class_alias(GamePlayerToken::class, 'Google_Service_Games_GamePlayerToken');
