<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaExchangeRecaptchaTokenRequest extends \Google\Model
{
  
  public $recaptchaToken;

  
  public function setRecaptchaToken($recaptchaToken)
  {
    $this->recaptchaToken = $recaptchaToken;
  }
  
  public function getRecaptchaToken()
  {
    return $this->recaptchaToken;
  }
}


class_alias(GoogleFirebaseAppcheckV1betaExchangeRecaptchaTokenRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaExchangeRecaptchaTokenRequest');
