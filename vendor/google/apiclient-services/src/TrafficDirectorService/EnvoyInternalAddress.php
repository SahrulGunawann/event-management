<?php


namespace Google\Service\TrafficDirectorService;

class EnvoyInternalAddress extends \Google\Model
{
  
  public $endpointId;
  
  public $serverListenerName;

  
  public function setEndpointId($endpointId)
  {
    $this->endpointId = $endpointId;
  }
  
  public function getEndpointId()
  {
    return $this->endpointId;
  }
  
  public function setServerListenerName($serverListenerName)
  {
    $this->serverListenerName = $serverListenerName;
  }
  
  public function getServerListenerName()
  {
    return $this->serverListenerName;
  }
}


class_alias(EnvoyInternalAddress::class, 'Google_Service_TrafficDirectorService_EnvoyInternalAddress');
