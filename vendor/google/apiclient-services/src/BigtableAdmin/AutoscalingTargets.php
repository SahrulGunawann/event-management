<?php


namespace Google\Service\BigtableAdmin;

class AutoscalingTargets extends \Google\Model
{
  
  public $cpuUtilizationPercent;
  
  public $storageUtilizationGibPerNode;

  
  public function setCpuUtilizationPercent($cpuUtilizationPercent)
  {
    $this->cpuUtilizationPercent = $cpuUtilizationPercent;
  }
  
  public function getCpuUtilizationPercent()
  {
    return $this->cpuUtilizationPercent;
  }
  
  public function setStorageUtilizationGibPerNode($storageUtilizationGibPerNode)
  {
    $this->storageUtilizationGibPerNode = $storageUtilizationGibPerNode;
  }
  
  public function getStorageUtilizationGibPerNode()
  {
    return $this->storageUtilizationGibPerNode;
  }
}


class_alias(AutoscalingTargets::class, 'Google_Service_BigtableAdmin_AutoscalingTargets');
