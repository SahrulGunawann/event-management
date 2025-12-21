<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class NodeConfig extends \Google\Model
{
  
  public $cpuCount;
  
  public $memorySizeMb;

  
  public function setCpuCount($cpuCount)
  {
    $this->cpuCount = $cpuCount;
  }
  
  public function getCpuCount()
  {
    return $this->cpuCount;
  }
  
  public function setMemorySizeMb($memorySizeMb)
  {
    $this->memorySizeMb = $memorySizeMb;
  }
  
  public function getMemorySizeMb()
  {
    return $this->memorySizeMb;
  }
}


class_alias(NodeConfig::class, 'Google_Service_CloudMemorystoreforMemcached_NodeConfig');
