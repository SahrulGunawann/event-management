<?php


namespace Google\Service\Games;

class UnlinkPersonaRequest extends \Google\Model
{
  
  public $persona;
  
  public $sessionId;
  
  public $token;

  
  public function setPersona($persona)
  {
    $this->persona = $persona;
  }
  
  public function getPersona()
  {
    return $this->persona;
  }
  
  public function setSessionId($sessionId)
  {
    $this->sessionId = $sessionId;
  }
  
  public function getSessionId()
  {
    return $this->sessionId;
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


class_alias(UnlinkPersonaRequest::class, 'Google_Service_Games_UnlinkPersonaRequest');
