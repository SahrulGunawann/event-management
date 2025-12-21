<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaAttestationTokenResponse extends \Google\Model
{
  
  public $attestationToken;
  
  public $ttl;

  
  public function setAttestationToken($attestationToken)
  {
    $this->attestationToken = $attestationToken;
  }
  
  public function getAttestationToken()
  {
    return $this->attestationToken;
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


class_alias(GoogleFirebaseAppcheckV1betaAttestationTokenResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaAttestationTokenResponse');
