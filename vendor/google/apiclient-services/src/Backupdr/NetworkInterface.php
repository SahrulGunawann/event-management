<?php


namespace Google\Service\Backupdr;

class NetworkInterface extends \Google\Collection
{
  
  public const IPV6_ACCESS_TYPE_UNSPECIFIED_IPV6_ACCESS_TYPE = 'UNSPECIFIED_IPV6_ACCESS_TYPE';
  
  public const IPV6_ACCESS_TYPE_INTERNAL = 'INTERNAL';
  
  public const IPV6_ACCESS_TYPE_EXTERNAL = 'EXTERNAL';
  
  public const NIC_TYPE_NIC_TYPE_UNSPECIFIED = 'NIC_TYPE_UNSPECIFIED';
  
  public const NIC_TYPE_VIRTIO_NET = 'VIRTIO_NET';
  
  public const NIC_TYPE_GVNIC = 'GVNIC';
  
  public const STACK_TYPE_STACK_TYPE_UNSPECIFIED = 'STACK_TYPE_UNSPECIFIED';
  
  public const STACK_TYPE_IPV4_ONLY = 'IPV4_ONLY';
  
  public const STACK_TYPE_IPV4_IPV6 = 'IPV4_IPV6';
  protected $collection_key = 'ipv6AccessConfigs';
  protected $accessConfigsType = AccessConfig::class;
  protected $accessConfigsDataType = 'array';
  protected $aliasIpRangesType = AliasIpRange::class;
  protected $aliasIpRangesDataType = 'array';
  
  public $internalIpv6PrefixLength;
  protected $ipv6AccessConfigsType = AccessConfig::class;
  protected $ipv6AccessConfigsDataType = 'array';
  
  public $ipv6AccessType;
  
  public $ipv6Address;
  
  public $name;
  
  public $network;
  
  public $networkAttachment;
  
  public $networkIP;
  
  public $nicType;
  
  public $queueCount;
  
  public $stackType;
  
  public $subnetwork;

  
  public function setAccessConfigs($accessConfigs)
  {
    $this->accessConfigs = $accessConfigs;
  }
  
  public function getAccessConfigs()
  {
    return $this->accessConfigs;
  }
  
  public function setAliasIpRanges($aliasIpRanges)
  {
    $this->aliasIpRanges = $aliasIpRanges;
  }
  
  public function getAliasIpRanges()
  {
    return $this->aliasIpRanges;
  }
  
  public function setInternalIpv6PrefixLength($internalIpv6PrefixLength)
  {
    $this->internalIpv6PrefixLength = $internalIpv6PrefixLength;
  }
  
  public function getInternalIpv6PrefixLength()
  {
    return $this->internalIpv6PrefixLength;
  }
  
  public function setIpv6AccessConfigs($ipv6AccessConfigs)
  {
    $this->ipv6AccessConfigs = $ipv6AccessConfigs;
  }
  
  public function getIpv6AccessConfigs()
  {
    return $this->ipv6AccessConfigs;
  }
  
  public function setIpv6AccessType($ipv6AccessType)
  {
    $this->ipv6AccessType = $ipv6AccessType;
  }
  
  public function getIpv6AccessType()
  {
    return $this->ipv6AccessType;
  }
  
  public function setIpv6Address($ipv6Address)
  {
    $this->ipv6Address = $ipv6Address;
  }
  
  public function getIpv6Address()
  {
    return $this->ipv6Address;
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
  
  public function setNetworkAttachment($networkAttachment)
  {
    $this->networkAttachment = $networkAttachment;
  }
  
  public function getNetworkAttachment()
  {
    return $this->networkAttachment;
  }
  
  public function setNetworkIP($networkIP)
  {
    $this->networkIP = $networkIP;
  }
  
  public function getNetworkIP()
  {
    return $this->networkIP;
  }
  
  public function setNicType($nicType)
  {
    $this->nicType = $nicType;
  }
  
  public function getNicType()
  {
    return $this->nicType;
  }
  
  public function setQueueCount($queueCount)
  {
    $this->queueCount = $queueCount;
  }
  
  public function getQueueCount()
  {
    return $this->queueCount;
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


class_alias(NetworkInterface::class, 'Google_Service_Backupdr_NetworkInterface');
