<?php


namespace Google\Service\GKEHub;

class ConfigManagementContainerOverride extends \Google\Model
{
  
  public $containerName;
  
  public $cpuLimit;
  
  public $cpuRequest;
  
  public $memoryLimit;
  
  public $memoryRequest;

  
  public function setContainerName($containerName)
  {
    $this->containerName = $containerName;
  }
  
  public function getContainerName()
  {
    return $this->containerName;
  }
  
  public function setCpuLimit($cpuLimit)
  {
    $this->cpuLimit = $cpuLimit;
  }
  
  public function getCpuLimit()
  {
    return $this->cpuLimit;
  }
  
  public function setCpuRequest($cpuRequest)
  {
    $this->cpuRequest = $cpuRequest;
  }
  
  public function getCpuRequest()
  {
    return $this->cpuRequest;
  }
  
  public function setMemoryLimit($memoryLimit)
  {
    $this->memoryLimit = $memoryLimit;
  }
  
  public function getMemoryLimit()
  {
    return $this->memoryLimit;
  }
  
  public function setMemoryRequest($memoryRequest)
  {
    $this->memoryRequest = $memoryRequest;
  }
  
  public function getMemoryRequest()
  {
    return $this->memoryRequest;
  }
}


class_alias(ConfigManagementContainerOverride::class, 'Google_Service_GKEHub_ConfigManagementContainerOverride');
