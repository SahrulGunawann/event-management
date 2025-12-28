<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1ExchangeRecaptchaEnterpriseTokenRequest extends \Google\Model
{
  
  public $limitedUse;
  
  public $recaptchaEnterpriseToken;

  
  public function setLimitedUse($limitedUse)
  {
    $this->limitedUse = $limitedUse;
  }
  
  public function getLimitedUse()
  {
    return $this->limitedUse;
  }
  
  public function setRecaptchaEnterpriseToken($recaptchaEnterpriseToken)
  {
    $this->recaptchaEnterpriseToken = $recaptchaEnterpriseToken;
  }
  
  public function getRecaptchaEnterpriseToken()
  {
    return $this->recaptchaEnterpriseToken;
  }
}


class_alias(GoogleFirebaseAppcheckV1ExchangeRecaptchaEnterpriseTokenRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1ExchangeRecaptchaEnterpriseTokenRequest');
