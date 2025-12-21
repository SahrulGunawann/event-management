<?php


namespace Google\Service\GKEOnPrem;

class BareMetalNodePoolConfig extends \Google\Collection
{
  
  public const OPERATING_SYSTEM_OPERATING_SYSTEM_UNSPECIFIED = 'OPERATING_SYSTEM_UNSPECIFIED';
  
  public const OPERATING_SYSTEM_LINUX = 'LINUX';
  protected $collection_key = 'taints';
  protected $kubeletConfigType = BareMetalKubeletConfig::class;
  protected $kubeletConfigDataType = '';
  
  public $labels;
  protected $nodeConfigsType = BareMetalNodeConfig::class;
  protected $nodeConfigsDataType = 'array';
  
  public $operatingSystem;
  protected $taintsType = NodeTaint::class;
  protected $taintsDataType = 'array';

  
  public function setKubeletConfig(BareMetalKubeletConfig $kubeletConfig)
  {
    $this->kubeletConfig = $kubeletConfig;
  }
  
  public function getKubeletConfig()
  {
    return $this->kubeletConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setNodeConfigs($nodeConfigs)
  {
    $this->nodeConfigs = $nodeConfigs;
  }
  
  public function getNodeConfigs()
  {
    return $this->nodeConfigs;
  }
  
  public function setOperatingSystem($operatingSystem)
  {
    $this->operatingSystem = $operatingSystem;
  }
  
  public function getOperatingSystem()
  {
    return $this->operatingSystem;
  }
  
  public function setTaints($taints)
  {
    $this->taints = $taints;
  }
  
  public function getTaints()
  {
    return $this->taints;
  }
}


class_alias(BareMetalNodePoolConfig::class, 'Google_Service_GKEOnPrem_BareMetalNodePoolConfig');
