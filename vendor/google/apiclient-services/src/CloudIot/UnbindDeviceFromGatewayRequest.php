<?php


namespace Google\Service\CloudIot;

class UnbindDeviceFromGatewayRequest extends \Google\Model
{
  
  public $deviceId;
  
  public $gatewayId;

  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setGatewayId($gatewayId)
  {
    $this->gatewayId = $gatewayId;
  }
  
  public function getGatewayId()
  {
    return $this->gatewayId;
  }
}


class_alias(UnbindDeviceFromGatewayRequest::class, 'Google_Service_CloudIot_UnbindDeviceFromGatewayRequest');
