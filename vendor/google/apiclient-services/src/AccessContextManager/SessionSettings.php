<?php


namespace Google\Service\AccessContextManager;

class SessionSettings extends \Google\Model
{
  
  public const SESSION_REAUTH_METHOD_SESSION_REAUTH_METHOD_UNSPECIFIED = 'SESSION_REAUTH_METHOD_UNSPECIFIED';
  
  public const SESSION_REAUTH_METHOD_LOGIN = 'LOGIN';
  
  public const SESSION_REAUTH_METHOD_SECURITY_KEY = 'SECURITY_KEY';
  
  public const SESSION_REAUTH_METHOD_PASSWORD = 'PASSWORD';
  
  public $maxInactivity;
  
  public $sessionLength;
  
  public $sessionLengthEnabled;
  
  public $sessionReauthMethod;
  
  public $useOidcMaxAge;

  
  public function setMaxInactivity($maxInactivity)
  {
    $this->maxInactivity = $maxInactivity;
  }
  
  public function getMaxInactivity()
  {
    return $this->maxInactivity;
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
  
  public function setSessionReauthMethod($sessionReauthMethod)
  {
    $this->sessionReauthMethod = $sessionReauthMethod;
  }
  
  public function getSessionReauthMethod()
  {
    return $this->sessionReauthMethod;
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


class_alias(SessionSettings::class, 'Google_Service_AccessContextManager_SessionSettings');
