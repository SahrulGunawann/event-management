<?php


namespace Google\Service\AndroidPublisher;

class RemoteInAppUpdateDataPerBundle extends \Google\Model
{
  
  public $recoveredDeviceCount;
  
  public $totalDeviceCount;
  
  public $versionCode;

  
  public function setRecoveredDeviceCount($recoveredDeviceCount)
  {
    $this->recoveredDeviceCount = $recoveredDeviceCount;
  }
  
  public function getRecoveredDeviceCount()
  {
    return $this->recoveredDeviceCount;
  }
  
  public function setTotalDeviceCount($totalDeviceCount)
  {
    $this->totalDeviceCount = $totalDeviceCount;
  }
  
  public function getTotalDeviceCount()
  {
    return $this->totalDeviceCount;
  }
  
  public function setVersionCode($versionCode)
  {
    $this->versionCode = $versionCode;
  }
  
  public function getVersionCode()
  {
    return $this->versionCode;
  }
}


class_alias(RemoteInAppUpdateDataPerBundle::class, 'Google_Service_AndroidPublisher_RemoteInAppUpdateDataPerBundle');
