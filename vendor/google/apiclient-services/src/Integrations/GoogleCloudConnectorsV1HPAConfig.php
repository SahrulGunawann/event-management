<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1HPAConfig extends \Google\Model
{
  
  public $cpuUtilizationThreshold;
  
  public $memoryUtilizationThreshold;

  
  public function setCpuUtilizationThreshold($cpuUtilizationThreshold)
  {
    $this->cpuUtilizationThreshold = $cpuUtilizationThreshold;
  }
  
  public function getCpuUtilizationThreshold()
  {
    return $this->cpuUtilizationThreshold;
  }
  
  public function setMemoryUtilizationThreshold($memoryUtilizationThreshold)
  {
    $this->memoryUtilizationThreshold = $memoryUtilizationThreshold;
  }
  
  public function getMemoryUtilizationThreshold()
  {
    return $this->memoryUtilizationThreshold;
  }
}


class_alias(GoogleCloudConnectorsV1HPAConfig::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1HPAConfig');
