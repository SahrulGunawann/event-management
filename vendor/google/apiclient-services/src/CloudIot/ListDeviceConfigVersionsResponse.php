<?php


namespace Google\Service\CloudIot;

class ListDeviceConfigVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'deviceConfigs';
  protected $deviceConfigsType = DeviceConfig::class;
  protected $deviceConfigsDataType = 'array';

  
  public function setDeviceConfigs($deviceConfigs)
  {
    $this->deviceConfigs = $deviceConfigs;
  }
  
  public function getDeviceConfigs()
  {
    return $this->deviceConfigs;
  }
}


class_alias(ListDeviceConfigVersionsResponse::class, 'Google_Service_CloudIot_ListDeviceConfigVersionsResponse');
