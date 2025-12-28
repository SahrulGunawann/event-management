<?php


namespace Google\Service\NetworkManagement;

class VpnTunnelInfo extends \Google\Model
{
  
  public const ROUTING_TYPE_ROUTING_TYPE_UNSPECIFIED = 'ROUTING_TYPE_UNSPECIFIED';
  
  public const ROUTING_TYPE_ROUTE_BASED = 'ROUTE_BASED';
  
  public const ROUTING_TYPE_POLICY_BASED = 'POLICY_BASED';
  
  public const ROUTING_TYPE_DYNAMIC = 'DYNAMIC';
  
  public $displayName;
  
  public $networkUri;
  
  public $region;
  
  public $remoteGateway;
  
  public $remoteGatewayIp;
  
  public $routingType;
  
  public $sourceGateway;
  
  public $sourceGatewayIp;
  
  public $uri;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setNetworkUri($networkUri)
  {
    $this->networkUri = $networkUri;
  }
  
  public function getNetworkUri()
  {
    return $this->networkUri;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setRemoteGateway($remoteGateway)
  {
    $this->remoteGateway = $remoteGateway;
  }
  
  public function getRemoteGateway()
  {
    return $this->remoteGateway;
  }
  
  public function setRemoteGatewayIp($remoteGatewayIp)
  {
    $this->remoteGatewayIp = $remoteGatewayIp;
  }
  
  public function getRemoteGatewayIp()
  {
    return $this->remoteGatewayIp;
  }
  
  public function setRoutingType($routingType)
  {
    $this->routingType = $routingType;
  }
  
  public function getRoutingType()
  {
    return $this->routingType;
  }
  
  public function setSourceGateway($sourceGateway)
  {
    $this->sourceGateway = $sourceGateway;
  }
  
  public function getSourceGateway()
  {
    return $this->sourceGateway;
  }
  
  public function setSourceGatewayIp($sourceGatewayIp)
  {
    $this->sourceGatewayIp = $sourceGatewayIp;
  }
  
  public function getSourceGatewayIp()
  {
    return $this->sourceGatewayIp;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(VpnTunnelInfo::class, 'Google_Service_NetworkManagement_VpnTunnelInfo');
