<?php


namespace Google\Service\Compute;

class RouterBgpPeer extends \Google\Collection
{
  public const ADVERTISE_MODE_CUSTOM = 'CUSTOM';
  public const ADVERTISE_MODE_DEFAULT = 'DEFAULT';
  public const ENABLE_FALSE = 'FALSE';
  public const ENABLE_TRUE = 'TRUE';
  
  public const MANAGEMENT_TYPE_MANAGED_BY_ATTACHMENT = 'MANAGED_BY_ATTACHMENT';
  
  public const MANAGEMENT_TYPE_MANAGED_BY_USER = 'MANAGED_BY_USER';
  protected $collection_key = 'importPolicies';
  
  public $advertiseMode;
  
  public $advertisedGroups;
  protected $advertisedIpRangesType = RouterAdvertisedIpRange::class;
  protected $advertisedIpRangesDataType = 'array';
  
  public $advertisedRoutePriority;
  protected $bfdType = RouterBgpPeerBfd::class;
  protected $bfdDataType = '';
  protected $customLearnedIpRangesType = RouterBgpPeerCustomLearnedIpRange::class;
  protected $customLearnedIpRangesDataType = 'array';
  
  public $customLearnedRoutePriority;
  
  public $enable;
  
  public $enableIpv4;
  
  public $enableIpv6;
  
  public $exportPolicies;
  
  public $importPolicies;
  
  public $interfaceName;
  
  public $ipAddress;
  
  public $ipv4NexthopAddress;
  
  public $ipv6NexthopAddress;
  
  public $managementType;
  
  public $md5AuthenticationKeyName;
  
  public $name;
  
  public $peerAsn;
  
  public $peerIpAddress;
  
  public $peerIpv4NexthopAddress;
  
  public $peerIpv6NexthopAddress;
  
  public $routerApplianceInstance;

  
  public function setAdvertiseMode($advertiseMode)
  {
    $this->advertiseMode = $advertiseMode;
  }
  
  public function getAdvertiseMode()
  {
    return $this->advertiseMode;
  }
  
  public function setAdvertisedGroups($advertisedGroups)
  {
    $this->advertisedGroups = $advertisedGroups;
  }
  
  public function getAdvertisedGroups()
  {
    return $this->advertisedGroups;
  }
  
  public function setAdvertisedIpRanges($advertisedIpRanges)
  {
    $this->advertisedIpRanges = $advertisedIpRanges;
  }
  
  public function getAdvertisedIpRanges()
  {
    return $this->advertisedIpRanges;
  }
  
  public function setAdvertisedRoutePriority($advertisedRoutePriority)
  {
    $this->advertisedRoutePriority = $advertisedRoutePriority;
  }
  
  public function getAdvertisedRoutePriority()
  {
    return $this->advertisedRoutePriority;
  }
  
  public function setBfd(RouterBgpPeerBfd $bfd)
  {
    $this->bfd = $bfd;
  }
  
  public function getBfd()
  {
    return $this->bfd;
  }
  
  public function setCustomLearnedIpRanges($customLearnedIpRanges)
  {
    $this->customLearnedIpRanges = $customLearnedIpRanges;
  }
  
  public function getCustomLearnedIpRanges()
  {
    return $this->customLearnedIpRanges;
  }
  
  public function setCustomLearnedRoutePriority($customLearnedRoutePriority)
  {
    $this->customLearnedRoutePriority = $customLearnedRoutePriority;
  }
  
  public function getCustomLearnedRoutePriority()
  {
    return $this->customLearnedRoutePriority;
  }
  
  public function setEnable($enable)
  {
    $this->enable = $enable;
  }
  
  public function getEnable()
  {
    return $this->enable;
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
  
  public function setExportPolicies($exportPolicies)
  {
    $this->exportPolicies = $exportPolicies;
  }
  
  public function getExportPolicies()
  {
    return $this->exportPolicies;
  }
  
  public function setImportPolicies($importPolicies)
  {
    $this->importPolicies = $importPolicies;
  }
  
  public function getImportPolicies()
  {
    return $this->importPolicies;
  }
  
  public function setInterfaceName($interfaceName)
  {
    $this->interfaceName = $interfaceName;
  }
  
  public function getInterfaceName()
  {
    return $this->interfaceName;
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
  
  public function setManagementType($managementType)
  {
    $this->managementType = $managementType;
  }
  
  public function getManagementType()
  {
    return $this->managementType;
  }
  
  public function setMd5AuthenticationKeyName($md5AuthenticationKeyName)
  {
    $this->md5AuthenticationKeyName = $md5AuthenticationKeyName;
  }
  
  public function getMd5AuthenticationKeyName()
  {
    return $this->md5AuthenticationKeyName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPeerAsn($peerAsn)
  {
    $this->peerAsn = $peerAsn;
  }
  
  public function getPeerAsn()
  {
    return $this->peerAsn;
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
}


class_alias(RouterBgpPeer::class, 'Google_Service_Compute_RouterBgpPeer');
