<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaAppCheckToken extends \Google\Model
{
  
  public $attestationToken;
  
  public $token;
  
  public $ttl;

  
  public function setAttestationToken($attestationToken)
  {
    $this->attestationToken = $attestationToken;
  }
  
  public function getAttestationToken()
  {
    return $this->attestationToken;
  }
  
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


class_alias(GoogleFirebaseAppcheckV1betaAppCheckToken::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaAppCheckToken');
