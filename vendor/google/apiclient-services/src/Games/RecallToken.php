<?php


namespace Google\Service\Games;

class RecallToken extends \Google\Model
{
  
  public $expireTime;
  
  public $multiPlayerPersona;
  
  public $token;

  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setMultiPlayerPersona($multiPlayerPersona)
  {
    $this->multiPlayerPersona = $multiPlayerPersona;
  }
  
  public function getMultiPlayerPersona()
  {
    return $this->multiPlayerPersona;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
}


class_alias(RecallToken::class, 'Google_Service_Games_RecallToken');
