<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaAppAttestChallengeResponse extends \Google\Model
{
  
  public $challenge;
  
  public $ttl;

  
  public function setChallenge($challenge)
  {
    $this->challenge = $challenge;
  }
  
  public function getChallenge()
  {
    return $this->challenge;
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


class_alias(GoogleFirebaseAppcheckV1betaAppAttestChallengeResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaAppAttestChallengeResponse');
