<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1ExchangeAppAttestAssertionRequest extends \Google\Model
{
  
  public $artifact;
  
  public $assertion;
  
  public $challenge;
  
  public $limitedUse;

  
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
  
  public function setLimitedUse($limitedUse)
  {
    $this->limitedUse = $limitedUse;
  }
  
  public function getLimitedUse()
  {
    return $this->limitedUse;
  }
}


class_alias(GoogleFirebaseAppcheckV1ExchangeAppAttestAssertionRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1ExchangeAppAttestAssertionRequest');
