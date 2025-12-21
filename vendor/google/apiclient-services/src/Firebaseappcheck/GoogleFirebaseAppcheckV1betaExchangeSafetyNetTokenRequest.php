<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaExchangeSafetyNetTokenRequest extends \Google\Model
{
  
  public $safetyNetToken;

  
  public function setSafetyNetToken($safetyNetToken)
  {
    $this->safetyNetToken = $safetyNetToken;
  }
  
  public function getSafetyNetToken()
  {
    return $this->safetyNetToken;
  }
}


class_alias(GoogleFirebaseAppcheckV1betaExchangeSafetyNetTokenRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaExchangeSafetyNetTokenRequest');
