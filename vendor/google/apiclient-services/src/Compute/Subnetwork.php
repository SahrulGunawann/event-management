<?php


namespace Google\Service\Compute;

class Subnetwork extends \Google\Collection
{
  
  public const IPV6_ACCESS_TYPE_EXTERNAL = 'EXTERNAL';
  
  public const IPV6_ACCESS_TYPE_INTERNAL = 'INTERNAL';
  public const IPV6_GCE_ENDPOINT_VM_AND_FR = 'VM_AND_FR';
  public const IPV6_GCE_ENDPOINT_VM_ONLY = 'VM_ONLY';
  
  public const PRIVATE_IPV6_GOOGLE_ACCESS_DISABLE_GOOGLE_ACCESS = 'DISABLE_GOOGLE_ACCESS';
  
  public const PRIVATE_IPV6_GOOGLE_ACCESS_ENABLE_BIDIRECTIONAL_ACCESS_TO_GOOGLE = 'ENABLE_BIDIRECTIONAL_ACCESS_TO_GOOGLE';
  
  public const PRIVATE_IPV6_GOOGLE_ACCESS_ENABLE_OUTBOUND_VM_ACCESS_TO_GOOGLE = 'ENABLE_OUTBOUND_VM_ACCESS_TO_GOOGLE';
  
  public const PURPOSE_GLOBAL_MANAGED_PROXY = 'GLOBAL_MANAGED_PROXY';
  
  public const PURPOSE_INTERNAL_HTTPS_LOAD_BALANCER = 'INTERNAL_HTTPS_LOAD_BALANCER';
  
  public const PURPOSE_PEER_MIGRATION = 'PEER_MIGRATION';
  
  public const PURPOSE_PRIVATE = 'PRIVATE';
  
  public const PURPOSE_PRIVATE_NAT = 'PRIVATE_NAT';
  
  public const PURPOSE_PRIVATE_RFC_1918 = 'PRIVATE_RFC_1918';
  
  public const PURPOSE_PRIVATE_SERVICE_CONNECT = 'PRIVATE_SERVICE_CONNECT';
  
  public const PURPOSE_REGIONAL_MANAGED_PROXY = 'REGIONAL_MANAGED_PROXY';
  
  public const ROLE_ACTIVE = 'ACTIVE';
  
  public const ROLE_BACKUP = 'BACKUP';
  
  public const STACK_TYPE_IPV4_IPV6 = 'IPV4_IPV6';
  
  public const STACK_TYPE_IPV4_ONLY = 'IPV4_ONLY';
  
  public const STACK_TYPE_IPV6_ONLY = 'IPV6_ONLY';
  
  public const STATE_DRAINING = 'DRAINING';
  
  public const STATE_READY = 'READY';
  protected $collection_key = 'systemReservedInternalIpv6Ranges';
  
  public $allowSubnetCidrRoutesOverlap;
  
  public $creationTimestamp;
  
  public $description;
  
  public $enableFlowLogs;
  
  public $externalIpv6Prefix;
  
  public $fingerprint;
  
  public $gatewayAddress;
  
  public $id;
  
  public $internalIpv6Prefix;
  
  public $ipCidrRange;
  
  public $ipCollection;
  
  public $ipv6AccessType;
  
  public $ipv6CidrRange;
  
  public $ipv6GceEndpoint;
  
  public $kind;
  protected $logConfigType = SubnetworkLogConfig::class;
  protected $logConfigDataType = '';
  
  public $name;
  
  public $network;
  protected $paramsType = SubnetworkParams::class;
  protected $paramsDataType = '';
  
  public $privateIpGoogleAccess;
  
  public $privateIpv6GoogleAccess;
  
  public $purpose;
  
  public $region;
  
  public $reservedInternalRange;
  
  public $role;
  protected $secondaryIpRangesType = SubnetworkSecondaryRange::class;
  protected $secondaryIpRangesDataType = 'array';
  
  public $selfLink;
  
  public $stackType;
  
  public $state;
  
  public $systemReservedExternalIpv6Ranges;
  
  public $systemReservedInternalIpv6Ranges;
  protected $utilizationDetailsType = SubnetworkUtilizationDetails::class;
  protected $utilizationDetailsDataType = '';

  
  public function setAllowSubnetCidrRoutesOverlap($allowSubnetCidrRoutesOverlap)
  {
    $this->allowSubnetCidrRoutesOverlap = $allowSubnetCidrRoutesOverlap;
  }
  
  public function getAllowSubnetCidrRoutesOverlap()
  {
    return $this->allowSubnetCidrRoutesOverlap;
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
  
  public function setEnableFlowLogs($enableFlowLogs)
  {
    $this->enableFlowLogs = $enableFlowLogs;
  }
  
  public function getEnableFlowLogs()
  {
    return $this->enableFlowLogs;
  }
  
  public function setExternalIpv6Prefix($externalIpv6Prefix)
  {
    $this->externalIpv6Prefix = $externalIpv6Prefix;
  }
  
  public function getExternalIpv6Prefix()
  {
    return $this->externalIpv6Prefix;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setGatewayAddress($gatewayAddress)
  {
    $this->gatewayAddress = $gatewayAddress;
  }
  
  public function getGatewayAddress()
  {
    return $this->gatewayAddress;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInternalIpv6Prefix($internalIpv6Prefix)
  {
    $this->internalIpv6Prefix = $internalIpv6Prefix;
  }
  
  public function getInternalIpv6Prefix()
  {
    return $this->internalIpv6Prefix;
  }
  
  public function setIpCidrRange($ipCidrRange)
  {
    $this->ipCidrRange = $ipCidrRange;
  }
  
  public function getIpCidrRange()
  {
    return $this->ipCidrRange;
  }
  
  public function setIpCollection($ipCollection)
  {
    $this->ipCollection = $ipCollection;
  }
  
  public function getIpCollection()
  {
    return $this->ipCollection;
  }
  
  public function setIpv6AccessType($ipv6AccessType)
  {
    $this->ipv6AccessType = $ipv6AccessType;
  }
  
  public function getIpv6AccessType()
  {
    return $this->ipv6AccessType;
  }
  
  public function setIpv6CidrRange($ipv6CidrRange)
  {
    $this->ipv6CidrRange = $ipv6CidrRange;
  }
  
  public function getIpv6CidrRange()
  {
    return $this->ipv6CidrRange;
  }
  
  public function setIpv6GceEndpoint($ipv6GceEndpoint)
  {
    $this->ipv6GceEndpoint = $ipv6GceEndpoint;
  }
  
  public function getIpv6GceEndpoint()
  {
    return $this->ipv6GceEndpoint;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLogConfig(SubnetworkLogConfig $logConfig)
  {
    $this->logConfig = $logConfig;
  }
  
  public function getLogConfig()
  {
    return $this->logConfig;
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
  
  public function setParams(SubnetworkParams $params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setPrivateIpGoogleAccess($privateIpGoogleAccess)
  {
    $this->privateIpGoogleAccess = $privateIpGoogleAccess;
  }
  
  public function getPrivateIpGoogleAccess()
  {
    return $this->privateIpGoogleAccess;
  }
  
  public function setPrivateIpv6GoogleAccess($privateIpv6GoogleAccess)
  {
    $this->privateIpv6GoogleAccess = $privateIpv6GoogleAccess;
  }
  
  public function getPrivateIpv6GoogleAccess()
  {
    return $this->privateIpv6GoogleAccess;
  }
  
  public function setPurpose($purpose)
  {
    $this->purpose = $purpose;
  }
  
  public function getPurpose()
  {
    return $this->purpose;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setReservedInternalRange($reservedInternalRange)
  {
    $this->reservedInternalRange = $reservedInternalRange;
  }
  
  public function getReservedInternalRange()
  {
    return $this->reservedInternalRange;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setSecondaryIpRanges($secondaryIpRanges)
  {
    $this->secondaryIpRanges = $secondaryIpRanges;
  }
  
  public function getSecondaryIpRanges()
  {
    return $this->secondaryIpRanges;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setStackType($stackType)
  {
    $this->stackType = $stackType;
  }
  
  public function getStackType()
  {
    return $this->stackType;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSystemReservedExternalIpv6Ranges($systemReservedExternalIpv6Ranges)
  {
    $this->systemReservedExternalIpv6Ranges = $systemReservedExternalIpv6Ranges;
  }
  
  public function getSystemReservedExternalIpv6Ranges()
  {
    return $this->systemReservedExternalIpv6Ranges;
  }
  
  public function setSystemReservedInternalIpv6Ranges($systemReservedInternalIpv6Ranges)
  {
    $this->systemReservedInternalIpv6Ranges = $systemReservedInternalIpv6Ranges;
  }
  
  public function getSystemReservedInternalIpv6Ranges()
  {
    return $this->systemReservedInternalIpv6Ranges;
  }
  
  public function setUtilizationDetails(SubnetworkUtilizationDetails $utilizationDetails)
  {
    $this->utilizationDetails = $utilizationDetails;
  }
  
  public function getUtilizationDetails()
  {
    return $this->utilizationDetails;
  }
}


class_alias(Subnetwork::class, 'Google_Service_Compute_Subnetwork');
