<?php


namespace Google\Service\ManagedKafka;

class Cluster extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  protected $capacityConfigType = CapacityConfig::class;
  protected $capacityConfigDataType = '';
  
  public $createTime;
  protected $gcpConfigType = GcpConfig::class;
  protected $gcpConfigDataType = '';
  
  public $labels;
  
  public $name;
  protected $rebalanceConfigType = RebalanceConfig::class;
  protected $rebalanceConfigDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $state;
  protected $tlsConfigType = TlsConfig::class;
  protected $tlsConfigDataType = '';
  protected $updateOptionsType = UpdateOptions::class;
  protected $updateOptionsDataType = '';
  
  public $updateTime;

  
  public function setCapacityConfig(CapacityConfig $capacityConfig)
  {
    $this->capacityConfig = $capacityConfig;
  }
  
  public function getCapacityConfig()
  {
    return $this->capacityConfig;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setGcpConfig(GcpConfig $gcpConfig)
  {
    $this->gcpConfig = $gcpConfig;
  }
  
  public function getGcpConfig()
  {
    return $this->gcpConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRebalanceConfig(RebalanceConfig $rebalanceConfig)
  {
    $this->rebalanceConfig = $rebalanceConfig;
  }
  
  public function getRebalanceConfig()
  {
    return $this->rebalanceConfig;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTlsConfig(TlsConfig $tlsConfig)
  {
    $this->tlsConfig = $tlsConfig;
  }
  
  public function getTlsConfig()
  {
    return $this->tlsConfig;
  }
  
  public function setUpdateOptions(UpdateOptions $updateOptions)
  {
    $this->updateOptions = $updateOptions;
  }
  
  public function getUpdateOptions()
  {
    return $this->updateOptions;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Cluster::class, 'Google_Service_ManagedKafka_Cluster');
