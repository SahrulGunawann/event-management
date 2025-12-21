<?php


namespace Google\Service\Directory;

class ChromeOsMoveDevicesToOu extends \Google\Collection
{
  protected $collection_key = 'deviceIds';
  
  public $deviceIds;

  
  public function setDeviceIds($deviceIds)
  {
    $this->deviceIds = $deviceIds;
  }
  
  public function getDeviceIds()
  {
    return $this->deviceIds;
  }
}


class_alias(ChromeOsMoveDevicesToOu::class, 'Google_Service_Directory_ChromeOsMoveDevicesToOu');
