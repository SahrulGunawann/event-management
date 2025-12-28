<?php


namespace Google\Service\AndroidPublisher;

class DeviceTier extends \Google\Collection
{
  protected $collection_key = 'deviceGroupNames';
  
  public $deviceGroupNames;
  
  public $level;

  
  public function setDeviceGroupNames($deviceGroupNames)
  {
    $this->deviceGroupNames = $deviceGroupNames;
  }
  
  public function getDeviceGroupNames()
  {
    return $this->deviceGroupNames;
  }
  
  public function setLevel($level)
  {
    $this->level = $level;
  }
  
  public function getLevel()
  {
    return $this->level;
  }
}


class_alias(DeviceTier::class, 'Google_Service_AndroidPublisher_DeviceTier');
