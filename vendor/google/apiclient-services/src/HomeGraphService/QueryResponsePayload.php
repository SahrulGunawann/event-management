<?php


namespace Google\Service\HomeGraphService;

class QueryResponsePayload extends \Google\Model
{
  
  public $devices;

  
  public function setDevices($devices)
  {
    $this->devices = $devices;
  }
  
  public function getDevices()
  {
    return $this->devices;
  }
}


class_alias(QueryResponsePayload::class, 'Google_Service_HomeGraphService_QueryResponsePayload');
