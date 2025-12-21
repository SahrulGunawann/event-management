<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1ExchangeRecaptchaV3TokenRequest extends \Google\Model
{
  
  public $limitedUse;
  
  public $recaptchaV3Token;

  
  public function setLimitedUse($limitedUse)
  {
    $this->limitedUse = $limitedUse;
  }
  
  public function getLimitedUse()
  {
    return $this->limitedUse;
  }
  
  public function setRecaptchaV3Token($recaptchaV3Token)
  {
    $this->recaptchaV3Token = $recaptchaV3Token;
  }
  
  public function getRecaptchaV3Token()
  {
    return $this->recaptchaV3Token;
  }
}


class_alias(GoogleFirebaseAppcheckV1ExchangeRecaptchaV3TokenRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1ExchangeRecaptchaV3TokenRequest');
