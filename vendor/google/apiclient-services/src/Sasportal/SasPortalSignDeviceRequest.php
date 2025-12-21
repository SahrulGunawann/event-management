<?php


namespace Google\Service\Sasportal;

class SasPortalSignDeviceRequest extends \Google\Model
{
  protected $deviceType = SasPortalDevice::class;
  protected $deviceDataType = '';

  
  public function setDevice(SasPortalDevice $device)
  {
    $this->device = $device;
  }
  
  public function getDevice()
  {
    return $this->device;
  }
}


class_alias(SasPortalSignDeviceRequest::class, 'Google_Service_Sasportal_SasPortalSignDeviceRequest');
