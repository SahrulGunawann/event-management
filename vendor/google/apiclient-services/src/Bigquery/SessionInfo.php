<?php


namespace Google\Service\Bigquery;

class SessionInfo extends \Google\Model
{
  
  public $sessionId;

  
  public function setSessionId($sessionId)
  {
    $this->sessionId = $sessionId;
  }
  
  public function getSessionId()
  {
    return $this->sessionId;
  }
}


class_alias(SessionInfo::class, 'Google_Service_Bigquery_SessionInfo');
