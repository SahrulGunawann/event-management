<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaExchangeDeviceCheckTokenRequest extends \Google\Model
{
  
  public $deviceToken;

  
  public function setDeviceToken($deviceToken)
  {
    $this->deviceToken = $deviceToken;
  }
  
  public function getDeviceToken()
  {
    return $this->deviceToken;
  }
}


class_alias(GoogleFirebaseAppcheckV1betaExchangeDeviceCheckTokenRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaExchangeDeviceCheckTokenRequest');
