<?php


namespace Google\Service\Compute;

class PublicDelegatedPrefix extends \Google\Collection
{
  
  public const BYOIP_API_VERSION_V1 = 'V1';
  
  public const BYOIP_API_VERSION_V2 = 'V2';
  
  public const IPV6_ACCESS_TYPE_EXTERNAL = 'EXTERNAL';
  
  public const IPV6_ACCESS_TYPE_INTERNAL = 'INTERNAL';
  
  public const MODE_DELEGATION = 'DELEGATION';
  
  public const MODE_EXTERNAL_IPV6_FORWARDING_RULE_CREATION = 'EXTERNAL_IPV6_FORWARDING_RULE_CREATION';
  
  public const MODE_EXTERNAL_IPV6_SUBNETWORK_CREATION = 'EXTERNAL_IPV6_SUBNETWORK_CREATION';
  
  public const MODE_INTERNAL_IPV6_SUBNETWORK_CREATION = 'INTERNAL_IPV6_SUBNETWORK_CREATION';
  
  public const STATUS_ACTIVE = 'ACTIVE';
  
  public const STATUS_ANNOUNCED = 'ANNOUNCED';
  
  public const STATUS_ANNOUNCED_TO_GOOGLE = 'ANNOUNCED_TO_GOOGLE';
  
  public const STATUS_ANNOUNCED_TO_INTERNET = 'ANNOUNCED_TO_INTERNET';
  
  public const STATUS_DELETING = 'DELETING';
  
  public const STATUS_INITIALIZING = 'INITIALIZING';
  
  public const STATUS_READY_TO_ANNOUNCE = 'READY_TO_ANNOUNCE';
  protected $collection_key = 'publicDelegatedSubPrefixs';
  
  public $allocatablePrefixLength;
  
  public $byoipApiVersion;
  
  public $creationTimestamp;
  
  public $description;
  
  public $enableEnhancedIpv4Allocation;
  
  public $fingerprint;
  
  public $id;
  
  public $ipCidrRange;
  
  public $ipv6AccessType;
  
  public $isLiveMigration;
  
  public $kind;
  
  public $mode;
  
  public $name;
  
  public $parentPrefix;
  protected $publicDelegatedSubPrefixsType = PublicDelegatedPrefixPublicDelegatedSubPrefix::class;
  protected $publicDelegatedSubPrefixsDataType = 'array';
  
  public $region;
  
  public $selfLink;
  
  public $status;

  
  public function setAllocatablePrefixLength($allocatablePrefixLength)
  {
    $this->allocatablePrefixLength = $allocatablePrefixLength;
  }
  
  public function getAllocatablePrefixLength()
  {
    return $this->allocatablePrefixLength;
  }
  
  public function setByoipApiVersion($byoipApiVersion)
  {
    $this->byoipApiVersion = $byoipApiVersion;
  }
  
  public function getByoipApiVersion()
  {
    return $this->byoipApiVersion;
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
  
  public function setEnableEnhancedIpv4Allocation($enableEnhancedIpv4Allocation)
  {
    $this->enableEnhancedIpv4Allocation = $enableEnhancedIpv4Allocation;
  }
  
  public function getEnableEnhancedIpv4Allocation()
  {
    return $this->enableEnhancedIpv4Allocation;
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
  
  public function setIsLiveMigration($isLiveMigration)
  {
    $this->isLiveMigration = $isLiveMigration;
  }
  
  public function getIsLiveMigration()
  {
    return $this->isLiveMigration;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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
  
  public function setParentPrefix($parentPrefix)
  {
    $this->parentPrefix = $parentPrefix;
  }
  
  public function getParentPrefix()
  {
    return $this->parentPrefix;
  }
  
  public function setPublicDelegatedSubPrefixs($publicDelegatedSubPrefixs)
  {
    $this->publicDelegatedSubPrefixs = $publicDelegatedSubPrefixs;
  }
  
  public function getPublicDelegatedSubPrefixs()
  {
    return $this->publicDelegatedSubPrefixs;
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
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(PublicDelegatedPrefix::class, 'Google_Service_Compute_PublicDelegatedPrefix');
