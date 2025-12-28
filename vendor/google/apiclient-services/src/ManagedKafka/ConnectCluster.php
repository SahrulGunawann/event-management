<?php


namespace Google\Service\ManagedKafka;

class ConnectCluster extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_DETACHED = 'DETACHED';
  protected $capacityConfigType = CapacityConfig::class;
  protected $capacityConfigDataType = '';
  
  public $config;
  
  public $createTime;
  protected $gcpConfigType = ConnectGcpConfig::class;
  protected $gcpConfigDataType = '';
  
  public $kafkaCluster;
  
  public $labels;
  
  public $name;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $state;
  
  public $updateTime;

  
  public function setCapacityConfig(CapacityConfig $capacityConfig)
  {
    $this->capacityConfig = $capacityConfig;
  }
  
  public function getCapacityConfig()
  {
    return $this->capacityConfig;
  }
  
  public function setConfig($config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setGcpConfig(ConnectGcpConfig $gcpConfig)
  {
    $this->gcpConfig = $gcpConfig;
  }
  
  public function getGcpConfig()
  {
    return $this->gcpConfig;
  }
  
  public function setKafkaCluster($kafkaCluster)
  {
    $this->kafkaCluster = $kafkaCluster;
  }
  
  public function getKafkaCluster()
  {
    return $this->kafkaCluster;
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
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(ConnectCluster::class, 'Google_Service_ManagedKafka_ConnectCluster');
