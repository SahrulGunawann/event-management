<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaExchangeRecaptchaV3TokenRequest extends \Google\Model
{
  
  public $recaptchaV3Token;

  
  public function setRecaptchaV3Token($recaptchaV3Token)
  {
    $this->recaptchaV3Token = $recaptchaV3Token;
  }
  
  public function getRecaptchaV3Token()
  {
    return $this->recaptchaV3Token;
  }
}


class_alias(GoogleFirebaseAppcheckV1betaExchangeRecaptchaV3TokenRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaExchangeRecaptchaV3TokenRequest');
