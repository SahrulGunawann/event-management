<?php


namespace Google\Service\Walletobjects;

class DeviceContext extends \Google\Model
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


class_alias(DeviceContext::class, 'Google_Service_Walletobjects_DeviceContext');
