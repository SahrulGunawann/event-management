<?php


namespace Google\Service\Compute;

class AccessConfig extends \Google\Model
{
  
  public const NETWORK_TIER_FIXED_STANDARD = 'FIXED_STANDARD';
  
  public const NETWORK_TIER_PREMIUM = 'PREMIUM';
  
  public const NETWORK_TIER_STANDARD = 'STANDARD';
  
  public const NETWORK_TIER_STANDARD_OVERRIDES_FIXED_STANDARD = 'STANDARD_OVERRIDES_FIXED_STANDARD';
  public const TYPE_DIRECT_IPV6 = 'DIRECT_IPV6';
  public const TYPE_ONE_TO_ONE_NAT = 'ONE_TO_ONE_NAT';
  
  public $externalIpv6;
  
  public $externalIpv6PrefixLength;
  
  public $kind;
  
  public $name;
  
  public $natIP;
  
  public $networkTier;
  
  public $publicPtrDomainName;
  
  public $securityPolicy;
  
  public $setPublicPtr;
  
  public $type;

  
  public function setExternalIpv6($externalIpv6)
  {
    $this->externalIpv6 = $externalIpv6;
  }
  
  public function getExternalIpv6()
  {
    return $this->externalIpv6;
  }
  
  public function setExternalIpv6PrefixLength($externalIpv6PrefixLength)
  {
    $this->externalIpv6PrefixLength = $externalIpv6PrefixLength;
  }
  
  public function getExternalIpv6PrefixLength()
  {
    return $this->externalIpv6PrefixLength;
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
  
  public function setNatIP($natIP)
  {
    $this->natIP = $natIP;
  }
  
  public function getNatIP()
  {
    return $this->natIP;
  }
  
  public function setNetworkTier($networkTier)
  {
    $this->networkTier = $networkTier;
  }
  
  public function getNetworkTier()
  {
    return $this->networkTier;
  }
  
  public function setPublicPtrDomainName($publicPtrDomainName)
  {
    $this->publicPtrDomainName = $publicPtrDomainName;
  }
  
  public function getPublicPtrDomainName()
  {
    return $this->publicPtrDomainName;
  }
  
  public function setSecurityPolicy($securityPolicy)
  {
    $this->securityPolicy = $securityPolicy;
  }
  
  public function getSecurityPolicy()
  {
    return $this->securityPolicy;
  }
  
  public function setSetPublicPtr($setPublicPtr)
  {
    $this->setPublicPtr = $setPublicPtr;
  }
  
  public function getSetPublicPtr()
  {
    return $this->setPublicPtr;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(AccessConfig::class, 'Google_Service_Compute_AccessConfig');
