<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1ExchangeDebugTokenRequest extends \Google\Model
{
  
  public $debugToken;
  
  public $limitedUse;

  
  public function setDebugToken($debugToken)
  {
    $this->debugToken = $debugToken;
  }
  
  public function getDebugToken()
  {
    return $this->debugToken;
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


class_alias(GoogleFirebaseAppcheckV1ExchangeDebugTokenRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1ExchangeDebugTokenRequest');
