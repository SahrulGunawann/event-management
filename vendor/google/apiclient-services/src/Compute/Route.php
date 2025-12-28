<?php


namespace Google\Service\Compute;

class Route extends \Google\Collection
{
  public const NEXT_HOP_ORIGIN_EGP = 'EGP';
  public const NEXT_HOP_ORIGIN_IGP = 'IGP';
  public const NEXT_HOP_ORIGIN_INCOMPLETE = 'INCOMPLETE';
  
  public const ROUTE_STATUS_ACTIVE = 'ACTIVE';
  
  public const ROUTE_STATUS_DROPPED = 'DROPPED';
  
  public const ROUTE_STATUS_INACTIVE = 'INACTIVE';
  
  public const ROUTE_STATUS_PENDING = 'PENDING';
  public const ROUTE_TYPE_BGP = 'BGP';
  public const ROUTE_TYPE_STATIC = 'STATIC';
  public const ROUTE_TYPE_SUBNET = 'SUBNET';
  public const ROUTE_TYPE_TRANSIT = 'TRANSIT';
  protected $collection_key = 'warnings';
  protected $asPathsType = RouteAsPath::class;
  protected $asPathsDataType = 'array';
  
  public $creationTimestamp;
  
  public $description;
  
  public $destRange;
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $network;
  
  public $nextHopGateway;
  
  public $nextHopHub;
  
  public $nextHopIlb;
  
  public $nextHopInstance;
  
  public $nextHopInterRegionCost;
  
  public $nextHopInterconnectAttachment;
  
  public $nextHopIp;
  
  public $nextHopMed;
  
  public $nextHopNetwork;
  
  public $nextHopOrigin;
  
  public $nextHopPeering;
  
  public $nextHopVpnTunnel;
  protected $paramsType = RouteParams::class;
  protected $paramsDataType = '';
  
  public $priority;
  
  public $routeStatus;
  
  public $routeType;
  
  public $selfLink;
  
  public $tags;
  protected $warningsType = RouteWarnings::class;
  protected $warningsDataType = 'array';

  
  public function setAsPaths($asPaths)
  {
    $this->asPaths = $asPaths;
  }
  
  public function getAsPaths()
  {
    return $this->asPaths;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDestRange($destRange)
  {
    $this->destRange = $destRange;
  }
  
  public function getDestRange()
  {
    return $this->destRange;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNextHopGateway($nextHopGateway)
  {
    $this->nextHopGateway = $nextHopGateway;
  }
  
  public function getNextHopGateway()
  {
    return $this->nextHopGateway;
  }
  
  public function setNextHopHub($nextHopHub)
  {
    $this->nextHopHub = $nextHopHub;
  }
  
  public function getNextHopHub()
  {
    return $this->nextHopHub;
  }
  
  public function setNextHopIlb($nextHopIlb)
  {
    $this->nextHopIlb = $nextHopIlb;
  }
  
  public function getNextHopIlb()
  {
    return $this->nextHopIlb;
  }
  
  public function setNextHopInstance($nextHopInstance)
  {
    $this->nextHopInstance = $nextHopInstance;
  }
  
  public function getNextHopInstance()
  {
    return $this->nextHopInstance;
  }
  
  public function setNextHopInterRegionCost($nextHopInterRegionCost)
  {
    $this->nextHopInterRegionCost = $nextHopInterRegionCost;
  }
  
  public function getNextHopInterRegionCost()
  {
    return $this->nextHopInterRegionCost;
  }
  
  public function setNextHopInterconnectAttachment($nextHopInterconnectAttachment)
  {
    $this->nextHopInterconnectAttachment = $nextHopInterconnectAttachment;
  }
  
  public function getNextHopInterconnectAttachment()
  {
    return $this->nextHopInterconnectAttachment;
  }
  
  public function setNextHopIp($nextHopIp)
  {
    $this->nextHopIp = $nextHopIp;
  }
  
  public function getNextHopIp()
  {
    return $this->nextHopIp;
  }
  
  public function setNextHopMed($nextHopMed)
  {
    $this->nextHopMed = $nextHopMed;
  }
  
  public function getNextHopMed()
  {
    return $this->nextHopMed;
  }
  
  public function setNextHopNetwork($nextHopNetwork)
  {
    $this->nextHopNetwork = $nextHopNetwork;
  }
  
  public function getNextHopNetwork()
  {
    return $this->nextHopNetwork;
  }
  
  public function setNextHopOrigin($nextHopOrigin)
  {
    $this->nextHopOrigin = $nextHopOrigin;
  }
  
  public function getNextHopOrigin()
  {
    return $this->nextHopOrigin;
  }
  
  public function setNextHopPeering($nextHopPeering)
  {
    $this->nextHopPeering = $nextHopPeering;
  }
  
  public function getNextHopPeering()
  {
    return $this->nextHopPeering;
  }
  
  public function setNextHopVpnTunnel($nextHopVpnTunnel)
  {
    $this->nextHopVpnTunnel = $nextHopVpnTunnel;
  }
  
  public function getNextHopVpnTunnel()
  {
    return $this->nextHopVpnTunnel;
  }
  
  public function setParams(RouteParams $params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setRouteStatus($routeStatus)
  {
    $this->routeStatus = $routeStatus;
  }
  
  public function getRouteStatus()
  {
    return $this->routeStatus;
  }
  
  public function setRouteType($routeType)
  {
    $this->routeType = $routeType;
  }
  
  public function getRouteType()
  {
    return $this->routeType;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(Route::class, 'Google_Service_Compute_Route');
