<?php


namespace Google\Service\TrafficDirectorService;

class SocketAddress extends \Google\Model
{
  public const PROTOCOL_TCP = 'TCP';
  public const PROTOCOL_UDP = 'UDP';
  
  public $address;
  
  public $ipv4Compat;
  
  public $namedPort;
  
  public $networkNamespaceFilepath;
  
  public $portValue;
  
  public $protocol;
  
  public $resolverName;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setIpv4Compat($ipv4Compat)
  {
    $this->ipv4Compat = $ipv4Compat;
  }
  
  public function getIpv4Compat()
  {
    return $this->ipv4Compat;
  }
  
  public function setNamedPort($namedPort)
  {
    $this->namedPort = $namedPort;
  }
  
  public function getNamedPort()
  {
    return $this->namedPort;
  }
  
  public function setNetworkNamespaceFilepath($networkNamespaceFilepath)
  {
    $this->networkNamespaceFilepath = $networkNamespaceFilepath;
  }
  
  public function getNetworkNamespaceFilepath()
  {
    return $this->networkNamespaceFilepath;
  }
  
  public function setPortValue($portValue)
  {
    $this->portValue = $portValue;
  }
  
  public function getPortValue()
  {
    return $this->portValue;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setResolverName($resolverName)
  {
    $this->resolverName = $resolverName;
  }
  
  public function getResolverName()
  {
    return $this->resolverName;
  }
}


class_alias(SocketAddress::class, 'Google_Service_TrafficDirectorService_SocketAddress');
