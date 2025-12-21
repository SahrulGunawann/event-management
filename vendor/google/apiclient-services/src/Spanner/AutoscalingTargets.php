<?php


namespace Google\Service\Spanner;

class AutoscalingTargets extends \Google\Model
{
  
  public $highPriorityCpuUtilizationPercent;
  
  public $storageUtilizationPercent;

  
  public function setHighPriorityCpuUtilizationPercent($highPriorityCpuUtilizationPercent)
  {
    $this->highPriorityCpuUtilizationPercent = $highPriorityCpuUtilizationPercent;
  }
  
  public function getHighPriorityCpuUtilizationPercent()
  {
    return $this->highPriorityCpuUtilizationPercent;
  }
  
  public function setStorageUtilizationPercent($storageUtilizationPercent)
  {
    $this->storageUtilizationPercent = $storageUtilizationPercent;
  }
  
  public function getStorageUtilizationPercent()
  {
    return $this->storageUtilizationPercent;
  }
}


class_alias(AutoscalingTargets::class, 'Google_Service_Spanner_AutoscalingTargets');
