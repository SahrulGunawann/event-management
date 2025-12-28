<?php


namespace Google\Service\Compute;

class NetworkEndpoint extends \Google\Model
{
  
  public $annotations;
  
  public $clientDestinationPort;
  
  public $fqdn;
  
  public $instance;
  
  public $ipAddress;
  
  public $ipv6Address;
  
  public $port;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setClientDestinationPort($clientDestinationPort)
  {
    $this->clientDestinationPort = $clientDestinationPort;
  }
  
  public function getClientDestinationPort()
  {
    return $this->clientDestinationPort;
  }
  
  public function setFqdn($fqdn)
  {
    $this->fqdn = $fqdn;
  }
  
  public function getFqdn()
  {
    return $this->fqdn;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setIpv6Address($ipv6Address)
  {
    $this->ipv6Address = $ipv6Address;
  }
  
  public function getIpv6Address()
  {
    return $this->ipv6Address;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
}


class_alias(NetworkEndpoint::class, 'Google_Service_Compute_NetworkEndpoint');
