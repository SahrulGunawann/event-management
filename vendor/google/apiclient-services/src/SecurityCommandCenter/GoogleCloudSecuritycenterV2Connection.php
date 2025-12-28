<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Connection extends \Google\Model
{
  
  public const PROTOCOL_PROTOCOL_UNSPECIFIED = 'PROTOCOL_UNSPECIFIED';
  
  public const PROTOCOL_ICMP = 'ICMP';
  
  public const PROTOCOL_TCP = 'TCP';
  
  public const PROTOCOL_UDP = 'UDP';
  
  public const PROTOCOL_GRE = 'GRE';
  
  public const PROTOCOL_ESP = 'ESP';
  
  public $destinationIp;
  
  public $destinationPort;
  
  public $protocol;
  
  public $sourceIp;
  
  public $sourcePort;

  
  public function setDestinationIp($destinationIp)
  {
    $this->destinationIp = $destinationIp;
  }
  
  public function getDestinationIp()
  {
    return $this->destinationIp;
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
  
  public function setSourceIp($sourceIp)
  {
    $this->sourceIp = $sourceIp;
  }
  
  public function getSourceIp()
  {
    return $this->sourceIp;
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


class_alias(GoogleCloudSecuritycenterV2Connection::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Connection');
