<?php


namespace Google\Service\Dataproc;

class GceClusterConfig extends \Google\Collection
{
  
  public const PRIVATE_IPV6_GOOGLE_ACCESS_PRIVATE_IPV6_GOOGLE_ACCESS_UNSPECIFIED = 'PRIVATE_IPV6_GOOGLE_ACCESS_UNSPECIFIED';
  
  public const PRIVATE_IPV6_GOOGLE_ACCESS_INHERIT_FROM_SUBNETWORK = 'INHERIT_FROM_SUBNETWORK';
  
  public const PRIVATE_IPV6_GOOGLE_ACCESS_OUTBOUND = 'OUTBOUND';
  
  public const PRIVATE_IPV6_GOOGLE_ACCESS_BIDIRECTIONAL = 'BIDIRECTIONAL';
  protected $collection_key = 'tags';
  
  public $autoZoneExcludeZoneUris;
  protected $confidentialInstanceConfigType = ConfidentialInstanceConfig::class;
  protected $confidentialInstanceConfigDataType = '';
  
  public $internalIpOnly;
  
  public $metadata;
  
  public $networkUri;
  protected $nodeGroupAffinityType = NodeGroupAffinity::class;
  protected $nodeGroupAffinityDataType = '';
  
  public $privateIpv6GoogleAccess;
  protected $reservationAffinityType = ReservationAffinity::class;
  protected $reservationAffinityDataType = '';
  
  public $resourceManagerTags;
  
  public $serviceAccount;
  
  public $serviceAccountScopes;
  protected $shieldedInstanceConfigType = ShieldedInstanceConfig::class;
  protected $shieldedInstanceConfigDataType = '';
  
  public $subnetworkUri;
  
  public $tags;
  
  public $zoneUri;

  
  public function setAutoZoneExcludeZoneUris($autoZoneExcludeZoneUris)
  {
    $this->autoZoneExcludeZoneUris = $autoZoneExcludeZoneUris;
  }
  
  public function getAutoZoneExcludeZoneUris()
  {
    return $this->autoZoneExcludeZoneUris;
  }
  
  public function setConfidentialInstanceConfig(ConfidentialInstanceConfig $confidentialInstanceConfig)
  {
    $this->confidentialInstanceConfig = $confidentialInstanceConfig;
  }
  
  public function getConfidentialInstanceConfig()
  {
    return $this->confidentialInstanceConfig;
  }
  
  public function setInternalIpOnly($internalIpOnly)
  {
    $this->internalIpOnly = $internalIpOnly;
  }
  
  public function getInternalIpOnly()
  {
    return $this->internalIpOnly;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setNetworkUri($networkUri)
  {
    $this->networkUri = $networkUri;
  }
  
  public function getNetworkUri()
  {
    return $this->networkUri;
  }
  
  public function setNodeGroupAffinity(NodeGroupAffinity $nodeGroupAffinity)
  {
    $this->nodeGroupAffinity = $nodeGroupAffinity;
  }
  
  public function getNodeGroupAffinity()
  {
    return $this->nodeGroupAffinity;
  }
  
  public function setPrivateIpv6GoogleAccess($privateIpv6GoogleAccess)
  {
    $this->privateIpv6GoogleAccess = $privateIpv6GoogleAccess;
  }
  
  public function getPrivateIpv6GoogleAccess()
  {
    return $this->privateIpv6GoogleAccess;
  }
  
  public function setReservationAffinity(ReservationAffinity $reservationAffinity)
  {
    $this->reservationAffinity = $reservationAffinity;
  }
  
  public function getReservationAffinity()
  {
    return $this->reservationAffinity;
  }
  
  public function setResourceManagerTags($resourceManagerTags)
  {
    $this->resourceManagerTags = $resourceManagerTags;
  }
  
  public function getResourceManagerTags()
  {
    return $this->resourceManagerTags;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setServiceAccountScopes($serviceAccountScopes)
  {
    $this->serviceAccountScopes = $serviceAccountScopes;
  }
  
  public function getServiceAccountScopes()
  {
    return $this->serviceAccountScopes;
  }
  
  public function setShieldedInstanceConfig(ShieldedInstanceConfig $shieldedInstanceConfig)
  {
    $this->shieldedInstanceConfig = $shieldedInstanceConfig;
  }
  
  public function getShieldedInstanceConfig()
  {
    return $this->shieldedInstanceConfig;
  }
  
  public function setSubnetworkUri($subnetworkUri)
  {
    $this->subnetworkUri = $subnetworkUri;
  }
  
  public function getSubnetworkUri()
  {
    return $this->subnetworkUri;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setZoneUri($zoneUri)
  {
    $this->zoneUri = $zoneUri;
  }
  
  public function getZoneUri()
  {
    return $this->zoneUri;
  }
}


class_alias(GceClusterConfig::class, 'Google_Service_Dataproc_GceClusterConfig');
