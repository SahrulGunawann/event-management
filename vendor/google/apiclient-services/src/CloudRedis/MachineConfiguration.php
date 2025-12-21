<?php


namespace Google\Service\CloudRedis;

class MachineConfiguration extends \Google\Model
{
  
  public $cpuCount;
  
  public $memorySizeInBytes;
  
  public $shardCount;
  
  public $vcpuCount;

  
  public function setCpuCount($cpuCount)
  {
    $this->cpuCount = $cpuCount;
  }
  
  public function getCpuCount()
  {
    return $this->cpuCount;
  }
  
  public function setMemorySizeInBytes($memorySizeInBytes)
  {
    $this->memorySizeInBytes = $memorySizeInBytes;
  }
  
  public function getMemorySizeInBytes()
  {
    return $this->memorySizeInBytes;
  }
  
  public function setShardCount($shardCount)
  {
    $this->shardCount = $shardCount;
  }
  
  public function getShardCount()
  {
    return $this->shardCount;
  }
  public function setVcpuCount($vcpuCount)
  {
    $this->vcpuCount = $vcpuCount;
  }
  public function getVcpuCount()
  {
    return $this->vcpuCount;
  }
}


class_alias(MachineConfiguration::class, 'Google_Service_CloudRedis_MachineConfiguration');
