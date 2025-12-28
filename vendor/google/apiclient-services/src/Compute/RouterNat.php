<?php


namespace Google\Service\Compute;

class RouterNat extends \Google\Collection
{
  
  public const AUTO_NETWORK_TIER_FIXED_STANDARD = 'FIXED_STANDARD';
  
  public const AUTO_NETWORK_TIER_PREMIUM = 'PREMIUM';
  
  public const AUTO_NETWORK_TIER_STANDARD = 'STANDARD';
  
  public const AUTO_NETWORK_TIER_STANDARD_OVERRIDES_FIXED_STANDARD = 'STANDARD_OVERRIDES_FIXED_STANDARD';
  
  public const NAT_IP_ALLOCATE_OPTION_AUTO_ONLY = 'AUTO_ONLY';
  
  public const NAT_IP_ALLOCATE_OPTION_MANUAL_ONLY = 'MANUAL_ONLY';
  
  public const SOURCE_SUBNETWORK_IP_RANGES_TO_NAT_ALL_SUBNETWORKS_ALL_IP_RANGES = 'ALL_SUBNETWORKS_ALL_IP_RANGES';
  
  public const SOURCE_SUBNETWORK_IP_RANGES_TO_NAT_ALL_SUBNETWORKS_ALL_PRIMARY_IP_RANGES = 'ALL_SUBNETWORKS_ALL_PRIMARY_IP_RANGES';
  
  public const SOURCE_SUBNETWORK_IP_RANGES_TO_NAT_LIST_OF_SUBNETWORKS = 'LIST_OF_SUBNETWORKS';
  
  public const SOURCE_SUBNETWORK_IP_RANGES_TO_NAT64_ALL_IPV6_SUBNETWORKS = 'ALL_IPV6_SUBNETWORKS';
  
  public const SOURCE_SUBNETWORK_IP_RANGES_TO_NAT64_LIST_OF_IPV6_SUBNETWORKS = 'LIST_OF_IPV6_SUBNETWORKS';
  
  public const TYPE_PRIVATE = 'PRIVATE';
  
  public const TYPE_PUBLIC = 'PUBLIC';
  protected $collection_key = 'subnetworks';
  
  public $autoNetworkTier;
  
  public $drainNatIps;
  
  public $enableDynamicPortAllocation;
  
  public $enableEndpointIndependentMapping;
  
  public $endpointTypes;
  
  public $icmpIdleTimeoutSec;
  protected $logConfigType = RouterNatLogConfig::class;
  protected $logConfigDataType = '';
  
  public $maxPortsPerVm;
  
  public $minPortsPerVm;
  
  public $name;
  protected $nat64SubnetworksType = RouterNatSubnetworkToNat64::class;
  protected $nat64SubnetworksDataType = 'array';
  
  public $natIpAllocateOption;
  
  public $natIps;
  protected $rulesType = RouterNatRule::class;
  protected $rulesDataType = 'array';
  
  public $sourceSubnetworkIpRangesToNat;
  
  public $sourceSubnetworkIpRangesToNat64;
  protected $subnetworksType = RouterNatSubnetworkToNat::class;
  protected $subnetworksDataType = 'array';
  
  public $tcpEstablishedIdleTimeoutSec;
  
  public $tcpTimeWaitTimeoutSec;
  
  public $tcpTransitoryIdleTimeoutSec;
  
  public $type;
  
  public $udpIdleTimeoutSec;

  
  public function setAutoNetworkTier($autoNetworkTier)
  {
    $this->autoNetworkTier = $autoNetworkTier;
  }
  
  public function getAutoNetworkTier()
  {
    return $this->autoNetworkTier;
  }
  
  public function setDrainNatIps($drainNatIps)
  {
    $this->drainNatIps = $drainNatIps;
  }
  
  public function getDrainNatIps()
  {
    return $this->drainNatIps;
  }
  
  public function setEnableDynamicPortAllocation($enableDynamicPortAllocation)
  {
    $this->enableDynamicPortAllocation = $enableDynamicPortAllocation;
  }
  
  public function getEnableDynamicPortAllocation()
  {
    return $this->enableDynamicPortAllocation;
  }
  
  public function setEnableEndpointIndependentMapping($enableEndpointIndependentMapping)
  {
    $this->enableEndpointIndependentMapping = $enableEndpointIndependentMapping;
  }
  
  public function getEnableEndpointIndependentMapping()
  {
    return $this->enableEndpointIndependentMapping;
  }
  
  public function setEndpointTypes($endpointTypes)
  {
    $this->endpointTypes = $endpointTypes;
  }
  
  public function getEndpointTypes()
  {
    return $this->endpointTypes;
  }
  
  public function setIcmpIdleTimeoutSec($icmpIdleTimeoutSec)
  {
    $this->icmpIdleTimeoutSec = $icmpIdleTimeoutSec;
  }
  
  public function getIcmpIdleTimeoutSec()
  {
    return $this->icmpIdleTimeoutSec;
  }
  
  public function setLogConfig(RouterNatLogConfig $logConfig)
  {
    $this->logConfig = $logConfig;
  }
  
  public function getLogConfig()
  {
    return $this->logConfig;
  }
  
  public function setMaxPortsPerVm($maxPortsPerVm)
  {
    $this->maxPortsPerVm = $maxPortsPerVm;
  }
  
  public function getMaxPortsPerVm()
  {
    return $this->maxPortsPerVm;
  }
  
  public function setMinPortsPerVm($minPortsPerVm)
  {
    $this->minPortsPerVm = $minPortsPerVm;
  }
  
  public function getMinPortsPerVm()
  {
    return $this->minPortsPerVm;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNat64Subnetworks($nat64Subnetworks)
  {
    $this->nat64Subnetworks = $nat64Subnetworks;
  }
  
  public function getNat64Subnetworks()
  {
    return $this->nat64Subnetworks;
  }
  
  public function setNatIpAllocateOption($natIpAllocateOption)
  {
    $this->natIpAllocateOption = $natIpAllocateOption;
  }
  
  public function getNatIpAllocateOption()
  {
    return $this->natIpAllocateOption;
  }
  
  public function setNatIps($natIps)
  {
    $this->natIps = $natIps;
  }
  
  public function getNatIps()
  {
    return $this->natIps;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
  
  public function setSourceSubnetworkIpRangesToNat($sourceSubnetworkIpRangesToNat)
  {
    $this->sourceSubnetworkIpRangesToNat = $sourceSubnetworkIpRangesToNat;
  }
  
  public function getSourceSubnetworkIpRangesToNat()
  {
    return $this->sourceSubnetworkIpRangesToNat;
  }
  
  public function setSourceSubnetworkIpRangesToNat64($sourceSubnetworkIpRangesToNat64)
  {
    $this->sourceSubnetworkIpRangesToNat64 = $sourceSubnetworkIpRangesToNat64;
  }
  
  public function getSourceSubnetworkIpRangesToNat64()
  {
    return $this->sourceSubnetworkIpRangesToNat64;
  }
  
  public function setSubnetworks($subnetworks)
  {
    $this->subnetworks = $subnetworks;
  }
  
  public function getSubnetworks()
  {
    return $this->subnetworks;
  }
  
  public function setTcpEstablishedIdleTimeoutSec($tcpEstablishedIdleTimeoutSec)
  {
    $this->tcpEstablishedIdleTimeoutSec = $tcpEstablishedIdleTimeoutSec;
  }
  
  public function getTcpEstablishedIdleTimeoutSec()
  {
    return $this->tcpEstablishedIdleTimeoutSec;
  }
  
  public function setTcpTimeWaitTimeoutSec($tcpTimeWaitTimeoutSec)
  {
    $this->tcpTimeWaitTimeoutSec = $tcpTimeWaitTimeoutSec;
  }
  
  public function getTcpTimeWaitTimeoutSec()
  {
    return $this->tcpTimeWaitTimeoutSec;
  }
  
  public function setTcpTransitoryIdleTimeoutSec($tcpTransitoryIdleTimeoutSec)
  {
    $this->tcpTransitoryIdleTimeoutSec = $tcpTransitoryIdleTimeoutSec;
  }
  
  public function getTcpTransitoryIdleTimeoutSec()
  {
    return $this->tcpTransitoryIdleTimeoutSec;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUdpIdleTimeoutSec($udpIdleTimeoutSec)
  {
    $this->udpIdleTimeoutSec = $udpIdleTimeoutSec;
  }
  
  public function getUdpIdleTimeoutSec()
  {
    return $this->udpIdleTimeoutSec;
  }
}


class_alias(RouterNat::class, 'Google_Service_Compute_RouterNat');
