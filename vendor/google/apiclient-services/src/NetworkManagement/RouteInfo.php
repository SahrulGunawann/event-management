<?php


namespace Google\Service\NetworkManagement;

class RouteInfo extends \Google\Collection
{
  
  public const NEXT_HOP_TYPE_NEXT_HOP_TYPE_UNSPECIFIED = 'NEXT_HOP_TYPE_UNSPECIFIED';
  
  public const NEXT_HOP_TYPE_NEXT_HOP_IP = 'NEXT_HOP_IP';
  
  public const NEXT_HOP_TYPE_NEXT_HOP_INSTANCE = 'NEXT_HOP_INSTANCE';
  
  public const NEXT_HOP_TYPE_NEXT_HOP_NETWORK = 'NEXT_HOP_NETWORK';
  
  public const NEXT_HOP_TYPE_NEXT_HOP_PEERING = 'NEXT_HOP_PEERING';
  
  public const NEXT_HOP_TYPE_NEXT_HOP_INTERCONNECT = 'NEXT_HOP_INTERCONNECT';
  
  public const NEXT_HOP_TYPE_NEXT_HOP_VPN_TUNNEL = 'NEXT_HOP_VPN_TUNNEL';
  
  public const NEXT_HOP_TYPE_NEXT_HOP_VPN_GATEWAY = 'NEXT_HOP_VPN_GATEWAY';
  
  public const NEXT_HOP_TYPE_NEXT_HOP_INTERNET_GATEWAY = 'NEXT_HOP_INTERNET_GATEWAY';
  
  public const NEXT_HOP_TYPE_NEXT_HOP_BLACKHOLE = 'NEXT_HOP_BLACKHOLE';
  
  public const NEXT_HOP_TYPE_NEXT_HOP_ILB = 'NEXT_HOP_ILB';
  
  public const NEXT_HOP_TYPE_NEXT_HOP_ROUTER_APPLIANCE = 'NEXT_HOP_ROUTER_APPLIANCE';
  
  public const NEXT_HOP_TYPE_NEXT_HOP_NCC_HUB = 'NEXT_HOP_NCC_HUB';
  
  public const NEXT_HOP_TYPE_SECURE_WEB_PROXY_GATEWAY = 'SECURE_WEB_PROXY_GATEWAY';
  
  public const ROUTE_SCOPE_ROUTE_SCOPE_UNSPECIFIED = 'ROUTE_SCOPE_UNSPECIFIED';
  
  public const ROUTE_SCOPE_NETWORK = 'NETWORK';
  
  public const ROUTE_SCOPE_NCC_HUB = 'NCC_HUB';
  
  public const ROUTE_TYPE_ROUTE_TYPE_UNSPECIFIED = 'ROUTE_TYPE_UNSPECIFIED';
  
  public const ROUTE_TYPE_SUBNET = 'SUBNET';
  
  public const ROUTE_TYPE_STATIC = 'STATIC';
  
  public const ROUTE_TYPE_DYNAMIC = 'DYNAMIC';
  
  public const ROUTE_TYPE_PEERING_SUBNET = 'PEERING_SUBNET';
  
  public const ROUTE_TYPE_PEERING_STATIC = 'PEERING_STATIC';
  
  public const ROUTE_TYPE_PEERING_DYNAMIC = 'PEERING_DYNAMIC';
  
  public const ROUTE_TYPE_POLICY_BASED = 'POLICY_BASED';
  
  public const ROUTE_TYPE_ADVERTISED = 'ADVERTISED';
  protected $collection_key = 'srcPortRanges';
  
  public $advertisedRouteNextHopUri;
  
  public $advertisedRouteSourceRouterUri;
  
  public $destIpRange;
  
  public $destPortRanges;
  
  public $displayName;
  
  public $instanceTags;
  
  public $nccHubRouteUri;
  
  public $nccHubUri;
  
  public $nccSpokeUri;
  
  public $networkUri;
  
  public $nextHop;
  
  public $nextHopNetworkUri;
  
  public $nextHopType;
  
  public $nextHopUri;
  
  public $originatingRouteDisplayName;
  
  public $originatingRouteUri;
  
  public $priority;
  
  public $protocols;
  
  public $region;
  
  public $routeScope;
  
  public $routeType;
  
  public $srcIpRange;
  
  public $srcPortRanges;
  
  public $uri;

  
  public function setAdvertisedRouteNextHopUri($advertisedRouteNextHopUri)
  {
    $this->advertisedRouteNextHopUri = $advertisedRouteNextHopUri;
  }
  
  public function getAdvertisedRouteNextHopUri()
  {
    return $this->advertisedRouteNextHopUri;
  }
  
  public function setAdvertisedRouteSourceRouterUri($advertisedRouteSourceRouterUri)
  {
    $this->advertisedRouteSourceRouterUri = $advertisedRouteSourceRouterUri;
  }
  
  public function getAdvertisedRouteSourceRouterUri()
  {
    return $this->advertisedRouteSourceRouterUri;
  }
  
  public function setDestIpRange($destIpRange)
  {
    $this->destIpRange = $destIpRange;
  }
  
  public function getDestIpRange()
  {
    return $this->destIpRange;
  }
  
  public function setDestPortRanges($destPortRanges)
  {
    $this->destPortRanges = $destPortRanges;
  }
  
  public function getDestPortRanges()
  {
    return $this->destPortRanges;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setInstanceTags($instanceTags)
  {
    $this->instanceTags = $instanceTags;
  }
  
  public function getInstanceTags()
  {
    return $this->instanceTags;
  }
  
  public function setNccHubRouteUri($nccHubRouteUri)
  {
    $this->nccHubRouteUri = $nccHubRouteUri;
  }
  
  public function getNccHubRouteUri()
  {
    return $this->nccHubRouteUri;
  }
  
  public function setNccHubUri($nccHubUri)
  {
    $this->nccHubUri = $nccHubUri;
  }
  
  public function getNccHubUri()
  {
    return $this->nccHubUri;
  }
  
  public function setNccSpokeUri($nccSpokeUri)
  {
    $this->nccSpokeUri = $nccSpokeUri;
  }
  
  public function getNccSpokeUri()
  {
    return $this->nccSpokeUri;
  }
  
  public function setNetworkUri($networkUri)
  {
    $this->networkUri = $networkUri;
  }
  
  public function getNetworkUri()
  {
    return $this->networkUri;
  }
  
  public function setNextHop($nextHop)
  {
    $this->nextHop = $nextHop;
  }
  
  public function getNextHop()
  {
    return $this->nextHop;
  }
  
  public function setNextHopNetworkUri($nextHopNetworkUri)
  {
    $this->nextHopNetworkUri = $nextHopNetworkUri;
  }
  
  public function getNextHopNetworkUri()
  {
    return $this->nextHopNetworkUri;
  }
  
  public function setNextHopType($nextHopType)
  {
    $this->nextHopType = $nextHopType;
  }
  
  public function getNextHopType()
  {
    return $this->nextHopType;
  }
  
  public function setNextHopUri($nextHopUri)
  {
    $this->nextHopUri = $nextHopUri;
  }
  
  public function getNextHopUri()
  {
    return $this->nextHopUri;
  }
  
  public function setOriginatingRouteDisplayName($originatingRouteDisplayName)
  {
    $this->originatingRouteDisplayName = $originatingRouteDisplayName;
  }
  
  public function getOriginatingRouteDisplayName()
  {
    return $this->originatingRouteDisplayName;
  }
  
  public function setOriginatingRouteUri($originatingRouteUri)
  {
    $this->originatingRouteUri = $originatingRouteUri;
  }
  
  public function getOriginatingRouteUri()
  {
    return $this->originatingRouteUri;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setProtocols($protocols)
  {
    $this->protocols = $protocols;
  }
  
  public function getProtocols()
  {
    return $this->protocols;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setRouteScope($routeScope)
  {
    $this->routeScope = $routeScope;
  }
  
  public function getRouteScope()
  {
    return $this->routeScope;
  }
  
  public function setRouteType($routeType)
  {
    $this->routeType = $routeType;
  }
  
  public function getRouteType()
  {
    return $this->routeType;
  }
  
  public function setSrcIpRange($srcIpRange)
  {
    $this->srcIpRange = $srcIpRange;
  }
  
  public function getSrcIpRange()
  {
    return $this->srcIpRange;
  }
  
  public function setSrcPortRanges($srcPortRanges)
  {
    $this->srcPortRanges = $srcPortRanges;
  }
  
  public function getSrcPortRanges()
  {
    return $this->srcPortRanges;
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


class_alias(RouteInfo::class, 'Google_Service_NetworkManagement_RouteInfo');
