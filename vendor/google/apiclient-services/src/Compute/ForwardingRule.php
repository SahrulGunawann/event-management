<?php


namespace Google\Service\Compute;

class ForwardingRule extends \Google\Collection
{
  public const IPP_ROTOCOL_AH = 'AH';
  public const IPP_ROTOCOL_ESP = 'ESP';
  public const IPP_ROTOCOL_ICMP = 'ICMP';
  public const IPP_ROTOCOL_L3_DEFAULT = 'L3_DEFAULT';
  public const IPP_ROTOCOL_SCTP = 'SCTP';
  public const IPP_ROTOCOL_TCP = 'TCP';
  public const IPP_ROTOCOL_UDP = 'UDP';
  public const EXTERNAL_MANAGED_BACKEND_BUCKET_MIGRATION_STATE_PREPARE = 'PREPARE';
  public const EXTERNAL_MANAGED_BACKEND_BUCKET_MIGRATION_STATE_TEST_ALL_TRAFFIC = 'TEST_ALL_TRAFFIC';
  public const EXTERNAL_MANAGED_BACKEND_BUCKET_MIGRATION_STATE_TEST_BY_PERCENTAGE = 'TEST_BY_PERCENTAGE';
  public const IP_VERSION_IPV4 = 'IPV4';
  public const IP_VERSION_IPV6 = 'IPV6';
  public const IP_VERSION_UNSPECIFIED_VERSION = 'UNSPECIFIED_VERSION';
  public const LOAD_BALANCING_SCHEME_EXTERNAL = 'EXTERNAL';
  public const LOAD_BALANCING_SCHEME_EXTERNAL_MANAGED = 'EXTERNAL_MANAGED';
  public const LOAD_BALANCING_SCHEME_INTERNAL = 'INTERNAL';
  public const LOAD_BALANCING_SCHEME_INTERNAL_MANAGED = 'INTERNAL_MANAGED';
  public const LOAD_BALANCING_SCHEME_INTERNAL_SELF_MANAGED = 'INTERNAL_SELF_MANAGED';
  public const LOAD_BALANCING_SCHEME_INVALID = 'INVALID';
  
  public const NETWORK_TIER_FIXED_STANDARD = 'FIXED_STANDARD';
  
  public const NETWORK_TIER_PREMIUM = 'PREMIUM';
  
  public const NETWORK_TIER_STANDARD = 'STANDARD';
  
  public const NETWORK_TIER_STANDARD_OVERRIDES_FIXED_STANDARD = 'STANDARD_OVERRIDES_FIXED_STANDARD';
  
  public const PSC_CONNECTION_STATUS_ACCEPTED = 'ACCEPTED';
  
  public const PSC_CONNECTION_STATUS_CLOSED = 'CLOSED';
  
  public const PSC_CONNECTION_STATUS_NEEDS_ATTENTION = 'NEEDS_ATTENTION';
  
  public const PSC_CONNECTION_STATUS_PENDING = 'PENDING';
  
  public const PSC_CONNECTION_STATUS_REJECTED = 'REJECTED';
  public const PSC_CONNECTION_STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  protected $collection_key = 'sourceIpRanges';
  protected $internal_gapi_mappings = [
        "iPAddress" => "IPAddress",
        "iPProtocol" => "IPProtocol",
  ];
  
  public $iPAddress;
  
  public $iPProtocol;
  
  public $allPorts;
  
  public $allowGlobalAccess;
  
  public $allowPscGlobalAccess;
  
  public $backendService;
  
  public $baseForwardingRule;
  
  public $creationTimestamp;
  
  public $description;
  
  public $externalManagedBackendBucketMigrationState;
  
  public $externalManagedBackendBucketMigrationTestingPercentage;
  
  public $fingerprint;
  
  public $id;
  
  public $ipCollection;
  
  public $ipVersion;
  
  public $isMirroringCollector;
  
  public $kind;
  
  public $labelFingerprint;
  
  public $labels;
  
  public $loadBalancingScheme;
  protected $metadataFiltersType = MetadataFilter::class;
  protected $metadataFiltersDataType = 'array';
  
  public $name;
  
  public $network;
  
  public $networkTier;
  
  public $noAutomateDnsZone;
  
  public $portRange;
  
  public $ports;
  
  public $pscConnectionId;
  
  public $pscConnectionStatus;
  
  public $region;
  
  public $selfLink;
  
  public $selfLinkWithId;
  protected $serviceDirectoryRegistrationsType = ForwardingRuleServiceDirectoryRegistration::class;
  protected $serviceDirectoryRegistrationsDataType = 'array';
  
  public $serviceLabel;
  
  public $serviceName;
  
  public $sourceIpRanges;
  
  public $subnetwork;
  
  public $target;

  
  public function setIPAddress($iPAddress)
  {
    $this->iPAddress = $iPAddress;
  }
  
  public function getIPAddress()
  {
    return $this->iPAddress;
  }
  
  public function setIPProtocol($iPProtocol)
  {
    $this->iPProtocol = $iPProtocol;
  }
  
  public function getIPProtocol()
  {
    return $this->iPProtocol;
  }
  
  public function setAllPorts($allPorts)
  {
    $this->allPorts = $allPorts;
  }
  
  public function getAllPorts()
  {
    return $this->allPorts;
  }
  
  public function setAllowGlobalAccess($allowGlobalAccess)
  {
    $this->allowGlobalAccess = $allowGlobalAccess;
  }
  
  public function getAllowGlobalAccess()
  {
    return $this->allowGlobalAccess;
  }
  
  public function setAllowPscGlobalAccess($allowPscGlobalAccess)
  {
    $this->allowPscGlobalAccess = $allowPscGlobalAccess;
  }
  
  public function getAllowPscGlobalAccess()
  {
    return $this->allowPscGlobalAccess;
  }
  
  public function setBackendService($backendService)
  {
    $this->backendService = $backendService;
  }
  
  public function getBackendService()
  {
    return $this->backendService;
  }
  
  public function setBaseForwardingRule($baseForwardingRule)
  {
    $this->baseForwardingRule = $baseForwardingRule;
  }
  
  public function getBaseForwardingRule()
  {
    return $this->baseForwardingRule;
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
  
  public function setExternalManagedBackendBucketMigrationState($externalManagedBackendBucketMigrationState)
  {
    $this->externalManagedBackendBucketMigrationState = $externalManagedBackendBucketMigrationState;
  }
  
  public function getExternalManagedBackendBucketMigrationState()
  {
    return $this->externalManagedBackendBucketMigrationState;
  }
  
  public function setExternalManagedBackendBucketMigrationTestingPercentage($externalManagedBackendBucketMigrationTestingPercentage)
  {
    $this->externalManagedBackendBucketMigrationTestingPercentage = $externalManagedBackendBucketMigrationTestingPercentage;
  }
  
  public function getExternalManagedBackendBucketMigrationTestingPercentage()
  {
    return $this->externalManagedBackendBucketMigrationTestingPercentage;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIpCollection($ipCollection)
  {
    $this->ipCollection = $ipCollection;
  }
  
  public function getIpCollection()
  {
    return $this->ipCollection;
  }
  
  public function setIpVersion($ipVersion)
  {
    $this->ipVersion = $ipVersion;
  }
  
  public function getIpVersion()
  {
    return $this->ipVersion;
  }
  
  public function setIsMirroringCollector($isMirroringCollector)
  {
    $this->isMirroringCollector = $isMirroringCollector;
  }
  
  public function getIsMirroringCollector()
  {
    return $this->isMirroringCollector;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabelFingerprint($labelFingerprint)
  {
    $this->labelFingerprint = $labelFingerprint;
  }
  
  public function getLabelFingerprint()
  {
    return $this->labelFingerprint;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLoadBalancingScheme($loadBalancingScheme)
  {
    $this->loadBalancingScheme = $loadBalancingScheme;
  }
  
  public function getLoadBalancingScheme()
  {
    return $this->loadBalancingScheme;
  }
  
  public function setMetadataFilters($metadataFilters)
  {
    $this->metadataFilters = $metadataFilters;
  }
  
  public function getMetadataFilters()
  {
    return $this->metadataFilters;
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
  
  public function setNetworkTier($networkTier)
  {
    $this->networkTier = $networkTier;
  }
  
  public function getNetworkTier()
  {
    return $this->networkTier;
  }
  
  public function setNoAutomateDnsZone($noAutomateDnsZone)
  {
    $this->noAutomateDnsZone = $noAutomateDnsZone;
  }
  
  public function getNoAutomateDnsZone()
  {
    return $this->noAutomateDnsZone;
  }
  
  public function setPortRange($portRange)
  {
    $this->portRange = $portRange;
  }
  
  public function getPortRange()
  {
    return $this->portRange;
  }
  
  public function setPorts($ports)
  {
    $this->ports = $ports;
  }
  
  public function getPorts()
  {
    return $this->ports;
  }
  
  public function setPscConnectionId($pscConnectionId)
  {
    $this->pscConnectionId = $pscConnectionId;
  }
  
  public function getPscConnectionId()
  {
    return $this->pscConnectionId;
  }
  
  public function setPscConnectionStatus($pscConnectionStatus)
  {
    $this->pscConnectionStatus = $pscConnectionStatus;
  }
  
  public function getPscConnectionStatus()
  {
    return $this->pscConnectionStatus;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSelfLinkWithId($selfLinkWithId)
  {
    $this->selfLinkWithId = $selfLinkWithId;
  }
  
  public function getSelfLinkWithId()
  {
    return $this->selfLinkWithId;
  }
  
  public function setServiceDirectoryRegistrations($serviceDirectoryRegistrations)
  {
    $this->serviceDirectoryRegistrations = $serviceDirectoryRegistrations;
  }
  
  public function getServiceDirectoryRegistrations()
  {
    return $this->serviceDirectoryRegistrations;
  }
  
  public function setServiceLabel($serviceLabel)
  {
    $this->serviceLabel = $serviceLabel;
  }
  
  public function getServiceLabel()
  {
    return $this->serviceLabel;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
  
  public function setSourceIpRanges($sourceIpRanges)
  {
    $this->sourceIpRanges = $sourceIpRanges;
  }
  
  public function getSourceIpRanges()
  {
    return $this->sourceIpRanges;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(ForwardingRule::class, 'Google_Service_Compute_ForwardingRule');
