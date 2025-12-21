<?php


namespace Google\Service\SASPortalTesting;

class SasPortalUpdateSignedDeviceRequest extends \Google\Model
{
  
  public $encodedDevice;
  
  public $installerId;

  
  public function setEncodedDevice($encodedDevice)
  {
    $this->encodedDevice = $encodedDevice;
  }
  
  public function getEncodedDevice()
  {
    return $this->encodedDevice;
  }
  
  public function setInstallerId($installerId)
  {
    $this->installerId = $installerId;
  }
  
  public function getInstallerId()
  {
    return $this->installerId;
  }
}


class_alias(SasPortalUpdateSignedDeviceRequest::class, 'Google_Service_SASPortalTesting_SasPortalUpdateSignedDeviceRequest');
