<?php


namespace Google\Service\Testing;

class Environment extends \Google\Model
{
  protected $androidDeviceType = AndroidDevice::class;
  protected $androidDeviceDataType = '';
  protected $iosDeviceType = IosDevice::class;
  protected $iosDeviceDataType = '';

  
  public function setAndroidDevice(AndroidDevice $androidDevice)
  {
    $this->androidDevice = $androidDevice;
  }
  
  public function getAndroidDevice()
  {
    return $this->androidDevice;
  }
  
  public function setIosDevice(IosDevice $iosDevice)
  {
    $this->iosDevice = $iosDevice;
  }
  
  public function getIosDevice()
  {
    return $this->iosDevice;
  }
}


class_alias(Environment::class, 'Google_Service_Testing_Environment');
