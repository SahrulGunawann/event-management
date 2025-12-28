<?php


namespace Google\Service\NetworkManagement;

class EndpointInfo extends \Google\Model
{
  
  public $destinationIp;
  
  public $destinationNetworkUri;
  
  public $destinationPort;
  
  public $protocol;
  
  public $sourceAgentUri;
  
  public $sourceIp;
  
  public $sourceNetworkUri;
  
  public $sourcePort;

  
  public function setDestinationIp($destinationIp)
  {
    $this->destinationIp = $destinationIp;
  }
  
  public function getDestinationIp()
  {
    return $this->destinationIp;
  }
  
  public function setDestinationNetworkUri($destinationNetworkUri)
  {
    $this->destinationNetworkUri = $destinationNetworkUri;
  }
  
  public function getDestinationNetworkUri()
  {
    return $this->destinationNetworkUri;
  }
  
  public function setDestinationPort($destinationPort)
  {
    $this->destinationPort = $destinationPort;
  }
  
  public function getDestinationPort()
  {
    return $this->destinationPort;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setSourceAgentUri($sourceAgentUri)
  {
    $this->sourceAgentUri = $sourceAgentUri;
  }
  
  public function getSourceAgentUri()
  {
    return $this->sourceAgentUri;
  }
  
  public function setSourceIp($sourceIp)
  {
    $this->sourceIp = $sourceIp;
  }
  
  public function getSourceIp()
  {
    return $this->sourceIp;
  }
  
  public function setSourceNetworkUri($sourceNetworkUri)
  {
    $this->sourceNetworkUri = $sourceNetworkUri;
  }
  
  public function getSourceNetworkUri()
  {
    return $this->sourceNetworkUri;
  }
  
  public function setSourcePort($sourcePort)
  {
    $this->sourcePort = $sourcePort;
  }
  
  public function getSourcePort()
  {
    return $this->sourcePort;
  }
}


class_alias(EndpointInfo::class, 'Google_Service_NetworkManagement_EndpointInfo');
