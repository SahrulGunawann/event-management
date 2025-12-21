<?php


namespace Google\Service\NetworkManagement;

class NatInfo extends \Google\Model
{
  
  public const CLOUD_NAT_GATEWAY_TYPE_CLOUD_NAT_GATEWAY_TYPE_UNSPECIFIED = 'CLOUD_NAT_GATEWAY_TYPE_UNSPECIFIED';
  
  public const CLOUD_NAT_GATEWAY_TYPE_PUBLIC_NAT44 = 'PUBLIC_NAT44';
  
  public const CLOUD_NAT_GATEWAY_TYPE_PUBLIC_NAT64 = 'PUBLIC_NAT64';
  
  public const CLOUD_NAT_GATEWAY_TYPE_PRIVATE_NAT_NCC = 'PRIVATE_NAT_NCC';
  
  public const CLOUD_NAT_GATEWAY_TYPE_PRIVATE_NAT_HYBRID = 'PRIVATE_NAT_HYBRID';
  
  public const CLOUD_NAT_GATEWAY_TYPE_PRIVATE_NAT64 = 'PRIVATE_NAT64';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_INTERNAL_TO_EXTERNAL = 'INTERNAL_TO_EXTERNAL';
  
  public const TYPE_EXTERNAL_TO_INTERNAL = 'EXTERNAL_TO_INTERNAL';
  
  public const TYPE_CLOUD_NAT = 'CLOUD_NAT';
  
  public const TYPE_PRIVATE_SERVICE_CONNECT = 'PRIVATE_SERVICE_CONNECT';
  
  public const TYPE_GKE_POD_IP_MASQUERADING = 'GKE_POD_IP_MASQUERADING';
  
  public $cloudNatGatewayType;
  
  public $natGatewayName;
  
  public $networkUri;
  
  public $newDestinationIp;
  
  public $newDestinationPort;
  
  public $newSourceIp;
  
  public $newSourcePort;
  
  public $oldDestinationIp;
  
  public $oldDestinationPort;
  
  public $oldSourceIp;
  
  public $oldSourcePort;
  
  public $protocol;
  
  public $routerUri;
  
  public $type;

  
  public function setCloudNatGatewayType($cloudNatGatewayType)
  {
    $this->cloudNatGatewayType = $cloudNatGatewayType;
  }
  
  public function getCloudNatGatewayType()
  {
    return $this->cloudNatGatewayType;
  }
  
  public function setNatGatewayName($natGatewayName)
  {
    $this->natGatewayName = $natGatewayName;
  }
  
  public function getNatGatewayName()
  {
    return $this->natGatewayName;
  }
  
  public function setNetworkUri($networkUri)
  {
    $this->networkUri = $networkUri;
  }
  
  public function getNetworkUri()
  {
    return $this->networkUri;
  }
  
  public function setNewDestinationIp($newDestinationIp)
  {
    $this->newDestinationIp = $newDestinationIp;
  }
  
  public function getNewDestinationIp()
  {
    return $this->newDestinationIp;
  }
  
  public function setNewDestinationPort($newDestinationPort)
  {
    $this->newDestinationPort = $newDestinationPort;
  }
  
  public function getNewDestinationPort()
  {
    return $this->newDestinationPort;
  }
  
  public function setNewSourceIp($newSourceIp)
  {
    $this->newSourceIp = $newSourceIp;
  }
  
  public function getNewSourceIp()
  {
    return $this->newSourceIp;
  }
  
  public function setNewSourcePort($newSourcePort)
  {
    $this->newSourcePort = $newSourcePort;
  }
  
  public function getNewSourcePort()
  {
    return $this->newSourcePort;
  }
  
  public function setOldDestinationIp($oldDestinationIp)
  {
    $this->oldDestinationIp = $oldDestinationIp;
  }
  
  public function getOldDestinationIp()
  {
    return $this->oldDestinationIp;
  }
  
  public function setOldDestinationPort($oldDestinationPort)
  {
    $this->oldDestinationPort = $oldDestinationPort;
  }
  
  public function getOldDestinationPort()
  {
    return $this->oldDestinationPort;
  }
  
  public function setOldSourceIp($oldSourceIp)
  {
    $this->oldSourceIp = $oldSourceIp;
  }
  
  public function getOldSourceIp()
  {
    return $this->oldSourceIp;
  }
  
  public function setOldSourcePort($oldSourcePort)
  {
    $this->oldSourcePort = $oldSourcePort;
  }
  
  public function getOldSourcePort()
  {
    return $this->oldSourcePort;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setRouterUri($routerUri)
  {
    $this->routerUri = $routerUri;
  }
  
  public function getRouterUri()
  {
    return $this->routerUri;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(NatInfo::class, 'Google_Service_NetworkManagement_NatInfo');
