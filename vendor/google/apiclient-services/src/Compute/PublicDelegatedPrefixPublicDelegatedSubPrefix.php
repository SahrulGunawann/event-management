<?php


namespace Google\Service\Compute;

class PublicDelegatedPrefixPublicDelegatedSubPrefix extends \Google\Model
{
  
  public const IPV6_ACCESS_TYPE_EXTERNAL = 'EXTERNAL';
  
  public const IPV6_ACCESS_TYPE_INTERNAL = 'INTERNAL';
  
  public const MODE_DELEGATION = 'DELEGATION';
  
  public const MODE_EXTERNAL_IPV6_FORWARDING_RULE_CREATION = 'EXTERNAL_IPV6_FORWARDING_RULE_CREATION';
  
  public const MODE_EXTERNAL_IPV6_SUBNETWORK_CREATION = 'EXTERNAL_IPV6_SUBNETWORK_CREATION';
  
  public const MODE_INTERNAL_IPV6_SUBNETWORK_CREATION = 'INTERNAL_IPV6_SUBNETWORK_CREATION';
  public const STATUS_ACTIVE = 'ACTIVE';
  public const STATUS_INACTIVE = 'INACTIVE';
  
  public $allocatablePrefixLength;
  
  public $delegateeProject;
  
  public $description;
  
  public $enableEnhancedIpv4Allocation;
  
  public $ipCidrRange;
  
  public $ipv6AccessType;
  
  public $isAddress;
  
  public $mode;
  
  public $name;
  
  public $region;
  
  public $status;

  
  public function setAllocatablePrefixLength($allocatablePrefixLength)
  {
    $this->allocatablePrefixLength = $allocatablePrefixLength;
  }
  
  public function getAllocatablePrefixLength()
  {
    return $this->allocatablePrefixLength;
  }
  
  public function setDelegateeProject($delegateeProject)
  {
    $this->delegateeProject = $delegateeProject;
  }
  
  public function getDelegateeProject()
  {
    return $this->delegateeProject;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnableEnhancedIpv4Allocation($enableEnhancedIpv4Allocation)
  {
    $this->enableEnhancedIpv4Allocation = $enableEnhancedIpv4Allocation;
  }
  
  public function getEnableEnhancedIpv4Allocation()
  {
    return $this->enableEnhancedIpv4Allocation;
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
  
  public function setIsAddress($isAddress)
  {
    $this->isAddress = $isAddress;
  }
  
  public function getIsAddress()
  {
    return $this->isAddress;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(PublicDelegatedPrefixPublicDelegatedSubPrefix::class, 'Google_Service_Compute_PublicDelegatedPrefixPublicDelegatedSubPrefix');
