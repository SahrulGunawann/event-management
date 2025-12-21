<?php


namespace Google\Service\CloudIot;

class ListDeviceStatesResponse extends \Google\Collection
{
  protected $collection_key = 'deviceStates';
  protected $deviceStatesType = DeviceState::class;
  protected $deviceStatesDataType = 'array';

  
  public function setDeviceStates($deviceStates)
  {
    $this->deviceStates = $deviceStates;
  }
  
  public function getDeviceStates()
  {
    return $this->deviceStates;
  }
}


class_alias(ListDeviceStatesResponse::class, 'Google_Service_CloudIot_ListDeviceStatesResponse');
