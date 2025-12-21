<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1ExchangeCustomTokenRequest extends \Google\Model
{
  
  public $customToken;
  
  public $limitedUse;

  
  public function setCustomToken($customToken)
  {
    $this->customToken = $customToken;
  }
  
  public function getCustomToken()
  {
    return $this->customToken;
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


class_alias(GoogleFirebaseAppcheckV1ExchangeCustomTokenRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1ExchangeCustomTokenRequest');
