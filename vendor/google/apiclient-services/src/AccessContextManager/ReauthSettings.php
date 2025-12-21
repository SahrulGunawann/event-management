<?php


namespace Google\Service\AccessContextManager;

class ReauthSettings extends \Google\Model
{
  
  public $maxInactivity;
  
  public $reauthMethod;
  
  public $sessionLength;
  
  public $sessionLengthEnabled;
  
  public $useOidcMaxAge;

  
  public function setMaxInactivity($maxInactivity)
  {
    $this->maxInactivity = $maxInactivity;
  }
  
  public function getMaxInactivity()
  {
    return $this->maxInactivity;
  }
  
  public function setReauthMethod($reauthMethod)
  {
    $this->reauthMethod = $reauthMethod;
  }
  
  public function getReauthMethod()
  {
    return $this->reauthMethod;
  }
  
  public function setSessionLength($sessionLength)
  {
    $this->sessionLength = $sessionLength;
  }
  
  public function getSessionLength()
  {
    return $this->sessionLength;
  }
  
  public function setSessionLengthEnabled($sessionLengthEnabled)
  {
    $this->sessionLengthEnabled = $sessionLengthEnabled;
  }
  
  public function getSessionLengthEnabled()
  {
    return $this->sessionLengthEnabled;
  }
  
  public function setUseOidcMaxAge($useOidcMaxAge)
  {
    $this->useOidcMaxAge = $useOidcMaxAge;
  }
  
  public function getUseOidcMaxAge()
  {
    return $this->useOidcMaxAge;
  }
}


class_alias(ReauthSettings::class, 'Google_Service_AccessContextManager_ReauthSettings');
