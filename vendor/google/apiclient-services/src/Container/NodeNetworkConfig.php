<?php


namespace Google\Service\Container;

class NodeNetworkConfig extends \Google\Collection
{
  protected $collection_key = 'additionalPodNetworkConfigs';
  protected $additionalNodeNetworkConfigsType = AdditionalNodeNetworkConfig::class;
  protected $additionalNodeNetworkConfigsDataType = 'array';
  protected $additionalPodNetworkConfigsType = AdditionalPodNetworkConfig::class;
  protected $additionalPodNetworkConfigsDataType = 'array';
  
  public $createPodRange;
  
  public $enablePrivateNodes;
  protected $networkPerformanceConfigType = NetworkPerformanceConfig::class;
  protected $networkPerformanceConfigDataType = '';
  protected $networkTierConfigType = NetworkTierConfig::class;
  protected $networkTierConfigDataType = '';
  protected $podCidrOverprovisionConfigType = PodCIDROverprovisionConfig::class;
  protected $podCidrOverprovisionConfigDataType = '';
  
  public $podIpv4CidrBlock;
  
  public $podIpv4RangeUtilization;
  
  public $podRange;
  
  public $subnetwork;

  
  public function setAdditionalNodeNetworkConfigs($additionalNodeNetworkConfigs)
  {
    $this->additionalNodeNetworkConfigs = $additionalNodeNetworkConfigs;
  }
  
  public function getAdditionalNodeNetworkConfigs()
  {
    return $this->additionalNodeNetworkConfigs;
  }
  
  public function setAdditionalPodNetworkConfigs($additionalPodNetworkConfigs)
  {
    $this->additionalPodNetworkConfigs = $additionalPodNetworkConfigs;
  }
  
  public function getAdditionalPodNetworkConfigs()
  {
    return $this->additionalPodNetworkConfigs;
  }
  
  public function setCreatePodRange($createPodRange)
  {
    $this->createPodRange = $createPodRange;
  }
  
  public function getCreatePodRange()
  {
    return $this->createPodRange;
  }
  
  public function setEnablePrivateNodes($enablePrivateNodes)
  {
    $this->enablePrivateNodes = $enablePrivateNodes;
  }
  
  public function getEnablePrivateNodes()
  {
    return $this->enablePrivateNodes;
  }
  
  public function setNetworkPerformanceConfig(NetworkPerformanceConfig $networkPerformanceConfig)
  {
    $this->networkPerformanceConfig = $networkPerformanceConfig;
  }
  
  public function getNetworkPerformanceConfig()
  {
    return $this->networkPerformanceConfig;
  }
  
  public function setNetworkTierConfig(NetworkTierConfig $networkTierConfig)
  {
    $this->networkTierConfig = $networkTierConfig;
  }
  
  public function getNetworkTierConfig()
  {
    return $this->networkTierConfig;
  }
  
  public function setPodCidrOverprovisionConfig(PodCIDROverprovisionConfig $podCidrOverprovisionConfig)
  {
    $this->podCidrOverprovisionConfig = $podCidrOverprovisionConfig;
  }
  
  public function getPodCidrOverprovisionConfig()
  {
    return $this->podCidrOverprovisionConfig;
  }
  
  public function setPodIpv4CidrBlock($podIpv4CidrBlock)
  {
    $this->podIpv4CidrBlock = $podIpv4CidrBlock;
  }
  
  public function getPodIpv4CidrBlock()
  {
    return $this->podIpv4CidrBlock;
  }
  public function setPodIpv4RangeUtilization($podIpv4RangeUtilization)
  {
    $this->podIpv4RangeUtilization = $podIpv4RangeUtilization;
  }
  public function getPodIpv4RangeUtilization()
  {
    return $this->podIpv4RangeUtilization;
  }
  
  public function setPodRange($podRange)
  {
    $this->podRange = $podRange;
  }
  
  public function getPodRange()
  {
    return $this->podRange;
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


class_alias(NodeNetworkConfig::class, 'Google_Service_Container_NodeNetworkConfig');
