<?php


namespace Google\Service\Compute;

class RouterStatusBgpPeerStatus extends \Google\Collection
{
  public const STATUS_DOWN = 'DOWN';
  public const STATUS_UNKNOWN = 'UNKNOWN';
  public const STATUS_UP = 'UP';
  
  public const STATUS_REASON_IPV4_PEER_ON_IPV6_ONLY_CONNECTION = 'IPV4_PEER_ON_IPV6_ONLY_CONNECTION';
  
  public const STATUS_REASON_IPV6_PEER_ON_IPV4_ONLY_CONNECTION = 'IPV6_PEER_ON_IPV4_ONLY_CONNECTION';
  
  public const STATUS_REASON_MD5_AUTH_INTERNAL_PROBLEM = 'MD5_AUTH_INTERNAL_PROBLEM';
  public const STATUS_REASON_STATUS_REASON_UNSPECIFIED = 'STATUS_REASON_UNSPECIFIED';
  protected $collection_key = 'advertisedRoutes';
  protected $advertisedRoutesType = Route::class;
  protected $advertisedRoutesDataType = 'array';
  protected $bfdStatusType = BfdStatus::class;
  protected $bfdStatusDataType = '';
  
  public $enableIpv4;
  
  public $enableIpv6;
  
  public $ipAddress;
  
  public $ipv4NexthopAddress;
  
  public $ipv6NexthopAddress;
  
  public $linkedVpnTunnel;
  
  public $md5AuthEnabled;
  
  public $name;
  
  public $numLearnedRoutes;
  
  public $peerIpAddress;
  
  public $peerIpv4NexthopAddress;
  
  public $peerIpv6NexthopAddress;
  
  public $routerApplianceInstance;
  
  public $state;
  
  public $status;
  
  public $statusReason;
  
  public $uptime;
  
  public $uptimeSeconds;

  
  public function setAdvertisedRoutes($advertisedRoutes)
  {
    $this->advertisedRoutes = $advertisedRoutes;
  }
  
  public function getAdvertisedRoutes()
  {
    return $this->advertisedRoutes;
  }
  
  public function setBfdStatus(BfdStatus $bfdStatus)
  {
    $this->bfdStatus = $bfdStatus;
  }
  
  public function getBfdStatus()
  {
    return $this->bfdStatus;
  }
  
  public function setEnableIpv4($enableIpv4)
  {
    $this->enableIpv4 = $enableIpv4;
  }
  
  public function getEnableIpv4()
  {
    return $this->enableIpv4;
  }
  
  public function setEnableIpv6($enableIpv6)
  {
    $this->enableIpv6 = $enableIpv6;
  }
  
  public function getEnableIpv6()
  {
    return $this->enableIpv6;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setIpv4NexthopAddress($ipv4NexthopAddress)
  {
    $this->ipv4NexthopAddress = $ipv4NexthopAddress;
  }
  
  public function getIpv4NexthopAddress()
  {
    return $this->ipv4NexthopAddress;
  }
  
  public function setIpv6NexthopAddress($ipv6NexthopAddress)
  {
    $this->ipv6NexthopAddress = $ipv6NexthopAddress;
  }
  
  public function getIpv6NexthopAddress()
  {
    return $this->ipv6NexthopAddress;
  }
  
  public function setLinkedVpnTunnel($linkedVpnTunnel)
  {
    $this->linkedVpnTunnel = $linkedVpnTunnel;
  }
  
  public function getLinkedVpnTunnel()
  {
    return $this->linkedVpnTunnel;
  }
  
  public function setMd5AuthEnabled($md5AuthEnabled)
  {
    $this->md5AuthEnabled = $md5AuthEnabled;
  }
  
  public function getMd5AuthEnabled()
  {
    return $this->md5AuthEnabled;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNumLearnedRoutes($numLearnedRoutes)
  {
    $this->numLearnedRoutes = $numLearnedRoutes;
  }
  
  public function getNumLearnedRoutes()
  {
    return $this->numLearnedRoutes;
  }
  
  public function setPeerIpAddress($peerIpAddress)
  {
    $this->peerIpAddress = $peerIpAddress;
  }
  
  public function getPeerIpAddress()
  {
    return $this->peerIpAddress;
  }
  
  public function setPeerIpv4NexthopAddress($peerIpv4NexthopAddress)
  {
    $this->peerIpv4NexthopAddress = $peerIpv4NexthopAddress;
  }
  
  public function getPeerIpv4NexthopAddress()
  {
    return $this->peerIpv4NexthopAddress;
  }
  
  public function setPeerIpv6NexthopAddress($peerIpv6NexthopAddress)
  {
    $this->peerIpv6NexthopAddress = $peerIpv6NexthopAddress;
  }
  
  public function getPeerIpv6NexthopAddress()
  {
    return $this->peerIpv6NexthopAddress;
  }
  
  public function setRouterApplianceInstance($routerApplianceInstance)
  {
    $this->routerApplianceInstance = $routerApplianceInstance;
  }
  
  public function getRouterApplianceInstance()
  {
    return $this->routerApplianceInstance;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStatusReason($statusReason)
  {
    $this->statusReason = $statusReason;
  }
  
  public function getStatusReason()
  {
    return $this->statusReason;
  }
  
  public function setUptime($uptime)
  {
    $this->uptime = $uptime;
  }
  
  public function getUptime()
  {
    return $this->uptime;
  }
  
  public function setUptimeSeconds($uptimeSeconds)
  {
    $this->uptimeSeconds = $uptimeSeconds;
  }
  
  public function getUptimeSeconds()
  {
    return $this->uptimeSeconds;
  }
}


class_alias(RouterStatusBgpPeerStatus::class, 'Google_Service_Compute_RouterStatusBgpPeerStatus');
