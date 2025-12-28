<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaDebugToken extends \Google\Model
{
  
  public $displayName;
  
  public $name;
  
  public $token;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(GoogleFirebaseAppcheckV1betaDebugToken::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaDebugToken');
