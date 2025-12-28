<?php


namespace Google\Service\ManagedKafka;

class CapacityConfig extends \Google\Model
{
  
  public $memoryBytes;
  
  public $vcpuCount;

  
  public function setMemoryBytes($memoryBytes)
  {
    $this->memoryBytes = $memoryBytes;
  }
  
  public function getMemoryBytes()
  {
    return $this->memoryBytes;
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


class_alias(CapacityConfig::class, 'Google_Service_ManagedKafka_CapacityConfig');
