<?php


namespace Google\Service\AndroidPublisher;

class DeviceId extends \Google\Model
{
  
  public $buildBrand;
  
  public $buildDevice;

  
  public function setBuildBrand($buildBrand)
  {
    $this->buildBrand = $buildBrand;
  }
  
  public function getBuildBrand()
  {
    return $this->buildBrand;
  }
  
  public function setBuildDevice($buildDevice)
  {
    $this->buildDevice = $buildDevice;
  }
  
  public function getBuildDevice()
  {
    return $this->buildDevice;
  }
}


class_alias(DeviceId::class, 'Google_Service_AndroidPublisher_DeviceId');
