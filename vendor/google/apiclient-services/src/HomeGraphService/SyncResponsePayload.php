<?php


namespace Google\Service\HomeGraphService;

class SyncResponsePayload extends \Google\Collection
{
  protected $collection_key = 'devices';
  
  public $agentUserId;
  protected $devicesType = Device::class;
  protected $devicesDataType = 'array';

  
  public function setAgentUserId($agentUserId)
  {
    $this->agentUserId = $agentUserId;
  }
  
  public function getAgentUserId()
  {
    return $this->agentUserId;
  }
  
  public function setDevices($devices)
  {
    $this->devices = $devices;
  }
  
  public function getDevices()
  {
    return $this->devices;
  }
}


class_alias(SyncResponsePayload::class, 'Google_Service_HomeGraphService_SyncResponsePayload');
