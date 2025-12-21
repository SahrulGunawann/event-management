<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1ExchangeDeviceCheckTokenRequest extends \Google\Model
{
  
  public $deviceToken;
  
  public $limitedUse;

  
  public function setDeviceToken($deviceToken)
  {
    $this->deviceToken = $deviceToken;
  }
  
  public function getDeviceToken()
  {
    return $this->deviceToken;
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


class_alias(GoogleFirebaseAppcheckV1ExchangeDeviceCheckTokenRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1ExchangeDeviceCheckTokenRequest');
