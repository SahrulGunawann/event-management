<?php


namespace Google\Service\GKEHub;

class ConfigManagementContainerResourceRequirements extends \Google\Model
{
  public $containerName;
  protected $cpuLimitType = ConfigManagementQuantity::class;
  protected $cpuLimitDataType = '';
  protected $memoryLimitType = ConfigManagementQuantity::class;
  protected $memoryLimitDataType = '';

  public function setContainerName($containerName)
  {
    $this->containerName = $containerName;
  }
  public function getContainerName()
  {
    return $this->containerName;
  }
  
  public function setCpuLimit(ConfigManagementQuantity $cpuLimit)
  {
    $this->cpuLimit = $cpuLimit;
  }
  
  public function getCpuLimit()
  {
    return $this->cpuLimit;
  }
  
  public function setMemoryLimit(ConfigManagementQuantity $memoryLimit)
  {
    $this->memoryLimit = $memoryLimit;
  }
  
  public function getMemoryLimit()
  {
    return $this->memoryLimit;
  }
}


class_alias(ConfigManagementContainerResourceRequirements::class, 'Google_Service_GKEHub_ConfigManagementContainerResourceRequirements');
