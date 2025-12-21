<?php


namespace Google\Service\Compute;

class PublicAdvertisedPrefix extends \Google\Collection
{
  
  public const BYOIP_API_VERSION_V1 = 'V1';
  
  public const BYOIP_API_VERSION_V2 = 'V2';
  
  public const IPV6_ACCESS_TYPE_EXTERNAL = 'EXTERNAL';
  
  public const IPV6_ACCESS_TYPE_INTERNAL = 'INTERNAL';
  
  public const PDP_SCOPE_GLOBAL = 'GLOBAL';
  
  public const PDP_SCOPE_GLOBAL_AND_REGIONAL = 'GLOBAL_AND_REGIONAL';
  
  public const PDP_SCOPE_REGIONAL = 'REGIONAL';
  
  public const STATUS_ANNOUNCED_TO_INTERNET = 'ANNOUNCED_TO_INTERNET';
  
  public const STATUS_INITIAL = 'INITIAL';
  
  public const STATUS_PREFIX_CONFIGURATION_COMPLETE = 'PREFIX_CONFIGURATION_COMPLETE';
  
  public const STATUS_PREFIX_CONFIGURATION_IN_PROGRESS = 'PREFIX_CONFIGURATION_IN_PROGRESS';
  
  public const STATUS_PREFIX_REMOVAL_IN_PROGRESS = 'PREFIX_REMOVAL_IN_PROGRESS';
  
  public const STATUS_PTR_CONFIGURED = 'PTR_CONFIGURED';
  
  public const STATUS_READY_TO_ANNOUNCE = 'READY_TO_ANNOUNCE';
  
  public const STATUS_REVERSE_DNS_LOOKUP_FAILED = 'REVERSE_DNS_LOOKUP_FAILED';
  
  public const STATUS_VALIDATED = 'VALIDATED';
  protected $collection_key = 'publicDelegatedPrefixs';
  
  public $byoipApiVersion;
  
  public $creationTimestamp;
  
  public $description;
  
  public $dnsVerificationIp;
  
  public $fingerprint;
  
  public $id;
  
  public $ipCidrRange;
  
  public $ipv6AccessType;
  
  public $kind;
  
  public $name;
  
  public $pdpScope;
  protected $publicDelegatedPrefixsType = PublicAdvertisedPrefixPublicDelegatedPrefix::class;
  protected $publicDelegatedPrefixsDataType = 'array';
  
  public $selfLink;
  
  public $sharedSecret;
  
  public $status;

  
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
  
  public function setDnsVerificationIp($dnsVerificationIp)
  {
    $this->dnsVerificationIp = $dnsVerificationIp;
  }
  
  public function getDnsVerificationIp()
  {
    return $this->dnsVerificationIp;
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
  
  public function setPdpScope($pdpScope)
  {
    $this->pdpScope = $pdpScope;
  }
  
  public function getPdpScope()
  {
    return $this->pdpScope;
  }
  
  public function setPublicDelegatedPrefixs($publicDelegatedPrefixs)
  {
    $this->publicDelegatedPrefixs = $publicDelegatedPrefixs;
  }
  
  public function getPublicDelegatedPrefixs()
  {
    return $this->publicDelegatedPrefixs;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSharedSecret($sharedSecret)
  {
    $this->sharedSecret = $sharedSecret;
  }
  
  public function getSharedSecret()
  {
    return $this->sharedSecret;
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


class_alias(PublicAdvertisedPrefix::class, 'Google_Service_Compute_PublicAdvertisedPrefix');
