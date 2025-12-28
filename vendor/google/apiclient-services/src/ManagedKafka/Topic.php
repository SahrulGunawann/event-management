<?php


namespace Google\Service\ManagedKafka;

class Topic extends \Google\Model
{
  
  public $configs;
  
  public $name;
  
  public $partitionCount;
  
  public $replicationFactor;

  
  public function setConfigs($configs)
  {
    $this->configs = $configs;
  }
  
  public function getConfigs()
  {
    return $this->configs;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPartitionCount($partitionCount)
  {
    $this->partitionCount = $partitionCount;
  }
  
  public function getPartitionCount()
  {
    return $this->partitionCount;
  }
  
  public function setReplicationFactor($replicationFactor)
  {
    $this->replicationFactor = $replicationFactor;
  }
  
  public function getReplicationFactor()
  {
    return $this->replicationFactor;
  }
}


class_alias(Topic::class, 'Google_Service_ManagedKafka_Topic');
