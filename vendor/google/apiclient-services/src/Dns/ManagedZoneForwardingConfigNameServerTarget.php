<?php


namespace Google\Service\Dns;

class ManagedZoneForwardingConfigNameServerTarget extends \Google\Model
{
  
  public const FORWARDING_PATH_default = 'default';
  
  public const FORWARDING_PATH_private = 'private';
  
  public $domainName;
  
  public $forwardingPath;
  
  public $ipv4Address;
  
  public $ipv6Address;
  
  public $kind;

  
  public function setDomainName($domainName)
  {
    $this->domainName = $domainName;
  }
  
  public function getDomainName()
  {
    return $this->domainName;
  }
  
  public function setForwardingPath($forwardingPath)
  {
    $this->forwardingPath = $forwardingPath;
  }
  
  public function getForwardingPath()
  {
    return $this->forwardingPath;
  }
  
  public function setIpv4Address($ipv4Address)
  {
    $this->ipv4Address = $ipv4Address;
  }
  
  public function getIpv4Address()
  {
    return $this->ipv4Address;
  }
  
  public function setIpv6Address($ipv6Address)
  {
    $this->ipv6Address = $ipv6Address;
  }
  
  public function getIpv6Address()
  {
    return $this->ipv6Address;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(ManagedZoneForwardingConfigNameServerTarget::class, 'Google_Service_Dns_ManagedZoneForwardingConfigNameServerTarget');
