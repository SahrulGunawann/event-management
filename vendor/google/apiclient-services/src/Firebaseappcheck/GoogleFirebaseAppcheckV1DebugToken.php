<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1DebugToken extends \Google\Model
{
  
  public $displayName;
  
  public $name;
  
  public $token;
  
  public $updateTime;

  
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
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleFirebaseAppcheckV1DebugToken::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1DebugToken');
