<?php


namespace Google\Service\Compute;

class UsableSubnetwork extends \Google\Collection
{
  
  public const IPV6_ACCESS_TYPE_EXTERNAL = 'EXTERNAL';
  
  public const IPV6_ACCESS_TYPE_INTERNAL = 'INTERNAL';
  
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
  protected $collection_key = 'secondaryIpRanges';
  
  public $externalIpv6Prefix;
  
  public $internalIpv6Prefix;
  
  public $ipCidrRange;
  
  public $ipv6AccessType;
  
  public $network;
  
  public $purpose;
  
  public $role;
  protected $secondaryIpRangesType = UsableSubnetworkSecondaryRange::class;
  protected $secondaryIpRangesDataType = 'array';
  
  public $stackType;
  
  public $subnetwork;

  
  public function setExternalIpv6Prefix($externalIpv6Prefix)
  {
    $this->externalIpv6Prefix = $externalIpv6Prefix;
  }
  
  public function getExternalIpv6Prefix()
  {
    return $this->externalIpv6Prefix;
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
  
  public function setIpv6AccessType($ipv6AccessType)
  {
    $this->ipv6AccessType = $ipv6AccessType;
  }
  
  public function getIpv6AccessType()
  {
    return $this->ipv6AccessType;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setPurpose($purpose)
  {
    $this->purpose = $purpose;
  }
  
  public function getPurpose()
  {
    return $this->purpose;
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
  
  public function setStackType($stackType)
  {
    $this->stackType = $stackType;
  }
  
  public function getStackType()
  {
    return $this->stackType;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
}


class_alias(UsableSubnetwork::class, 'Google_Service_Compute_UsableSubnetwork');
