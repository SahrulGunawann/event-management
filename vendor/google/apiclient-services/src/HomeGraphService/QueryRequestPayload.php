<?php


namespace Google\Service\HomeGraphService;

class QueryRequestPayload extends \Google\Collection
{
  protected $collection_key = 'devices';
  protected $devicesType = AgentDeviceId::class;
  protected $devicesDataType = 'array';

  
  public function setDevices($devices)
  {
    $this->devices = $devices;
  }
  
  public function getDevices()
  {
    return $this->devices;
  }
}


class_alias(QueryRequestPayload::class, 'Google_Service_HomeGraphService_QueryRequestPayload');
