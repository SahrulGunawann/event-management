<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1AppCheckToken extends \Google\Model
{
  
  public $token;
  
  public $ttl;

  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
}


class_alias(GoogleFirebaseAppcheckV1AppCheckToken::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1AppCheckToken');
