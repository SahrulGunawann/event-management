<?php


namespace Google\Service\Compute;

class FirewallPolicyRuleMatcher extends \Google\Collection
{
  public const DEST_NETWORK_TYPE_INTERNET = 'INTERNET';
  public const DEST_NETWORK_TYPE_INTRA_VPC = 'INTRA_VPC';
  public const DEST_NETWORK_TYPE_NON_INTERNET = 'NON_INTERNET';
  public const DEST_NETWORK_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  public const DEST_NETWORK_TYPE_VPC_NETWORKS = 'VPC_NETWORKS';
  public const SRC_NETWORK_TYPE_INTERNET = 'INTERNET';
  public const SRC_NETWORK_TYPE_INTRA_VPC = 'INTRA_VPC';
  public const SRC_NETWORK_TYPE_NON_INTERNET = 'NON_INTERNET';
  public const SRC_NETWORK_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  public const SRC_NETWORK_TYPE_VPC_NETWORKS = 'VPC_NETWORKS';
  protected $collection_key = 'srcThreatIntelligences';
  
  public $destAddressGroups;
  
  public $destFqdns;
  
  public $destIpRanges;
  
  public $destNetworkType;
  
  public $destRegionCodes;
  
  public $destThreatIntelligences;
  protected $layer4ConfigsType = FirewallPolicyRuleMatcherLayer4Config::class;
  protected $layer4ConfigsDataType = 'array';
  
  public $srcAddressGroups;
  
  public $srcFqdns;
  
  public $srcIpRanges;
  
  public $srcNetworkType;
  
  public $srcNetworks;
  
  public $srcRegionCodes;
  protected $srcSecureTagsType = FirewallPolicyRuleSecureTag::class;
  protected $srcSecureTagsDataType = 'array';
  
  public $srcThreatIntelligences;

  
  public function setDestAddressGroups($destAddressGroups)
  {
    $this->destAddressGroups = $destAddressGroups;
  }
  
  public function getDestAddressGroups()
  {
    return $this->destAddressGroups;
  }
  
  public function setDestFqdns($destFqdns)
  {
    $this->destFqdns = $destFqdns;
  }
  
  public function getDestFqdns()
  {
    return $this->destFqdns;
  }
  
  public function setDestIpRanges($destIpRanges)
  {
    $this->destIpRanges = $destIpRanges;
  }
  
  public function getDestIpRanges()
  {
    return $this->destIpRanges;
  }
  
  public function setDestNetworkType($destNetworkType)
  {
    $this->destNetworkType = $destNetworkType;
  }
  
  public function getDestNetworkType()
  {
    return $this->destNetworkType;
  }
  
  public function setDestRegionCodes($destRegionCodes)
  {
    $this->destRegionCodes = $destRegionCodes;
  }
  
  public function getDestRegionCodes()
  {
    return $this->destRegionCodes;
  }
  
  public function setDestThreatIntelligences($destThreatIntelligences)
  {
    $this->destThreatIntelligences = $destThreatIntelligences;
  }
  
  public function getDestThreatIntelligences()
  {
    return $this->destThreatIntelligences;
  }
  
  public function setLayer4Configs($layer4Configs)
  {
    $this->layer4Configs = $layer4Configs;
  }
  
  public function getLayer4Configs()
  {
    return $this->layer4Configs;
  }
  
  public function setSrcAddressGroups($srcAddressGroups)
  {
    $this->srcAddressGroups = $srcAddressGroups;
  }
  
  public function getSrcAddressGroups()
  {
    return $this->srcAddressGroups;
  }
  
  public function setSrcFqdns($srcFqdns)
  {
    $this->srcFqdns = $srcFqdns;
  }
  
  public function getSrcFqdns()
  {
    return $this->srcFqdns;
  }
  
  public function setSrcIpRanges($srcIpRanges)
  {
    $this->srcIpRanges = $srcIpRanges;
  }
  
  public function getSrcIpRanges()
  {
    return $this->srcIpRanges;
  }
  
  public function setSrcNetworkType($srcNetworkType)
  {
    $this->srcNetworkType = $srcNetworkType;
  }
  
  public function getSrcNetworkType()
  {
    return $this->srcNetworkType;
  }
  
  public function setSrcNetworks($srcNetworks)
  {
    $this->srcNetworks = $srcNetworks;
  }
  
  public function getSrcNetworks()
  {
    return $this->srcNetworks;
  }
  
  public function setSrcRegionCodes($srcRegionCodes)
  {
    $this->srcRegionCodes = $srcRegionCodes;
  }
  
  public function getSrcRegionCodes()
  {
    return $this->srcRegionCodes;
  }
  
  public function setSrcSecureTags($srcSecureTags)
  {
    $this->srcSecureTags = $srcSecureTags;
  }
  
  public function getSrcSecureTags()
  {
    return $this->srcSecureTags;
  }
  
  public function setSrcThreatIntelligences($srcThreatIntelligences)
  {
    $this->srcThreatIntelligences = $srcThreatIntelligences;
  }
  
  public function getSrcThreatIntelligences()
  {
    return $this->srcThreatIntelligences;
  }
}


class_alias(FirewallPolicyRuleMatcher::class, 'Google_Service_Compute_FirewallPolicyRuleMatcher');
