<?php


namespace Google\Service\Dataproc;

class GkeNodePoolAcceleratorConfig extends \Google\Model
{
  
  public $acceleratorCount;
  
  public $acceleratorType;
  
  public $gpuPartitionSize;

  
  public function setAcceleratorCount($acceleratorCount)
  {
    $this->acceleratorCount = $acceleratorCount;
  }
  
  public function getAcceleratorCount()
  {
    return $this->acceleratorCount;
  }
  
  public function setAcceleratorType($acceleratorType)
  {
    $this->acceleratorType = $acceleratorType;
  }
  
  public function getAcceleratorType()
  {
    return $this->acceleratorType;
  }
  
  public function setGpuPartitionSize($gpuPartitionSize)
  {
    $this->gpuPartitionSize = $gpuPartitionSize;
  }
  
  public function getGpuPartitionSize()
  {
    return $this->gpuPartitionSize;
  }
}


class_alias(GkeNodePoolAcceleratorConfig::class, 'Google_Service_Dataproc_GkeNodePoolAcceleratorConfig');
