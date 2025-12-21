<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaExchangeAppAttestAssertionRequest extends \Google\Model
{
  
  public $artifact;
  
  public $assertion;
  
  public $challenge;

  
  public function setArtifact($artifact)
  {
    $this->artifact = $artifact;
  }
  
  public function getArtifact()
  {
    return $this->artifact;
  }
  
  public function setAssertion($assertion)
  {
    $this->assertion = $assertion;
  }
  
  public function getAssertion()
  {
    return $this->assertion;
  }
  
  public function setChallenge($challenge)
  {
    $this->challenge = $challenge;
  }
  
  public function getChallenge()
  {
    return $this->challenge;
  }
}


class_alias(GoogleFirebaseAppcheckV1betaExchangeAppAttestAssertionRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaExchangeAppAttestAssertionRequest');
