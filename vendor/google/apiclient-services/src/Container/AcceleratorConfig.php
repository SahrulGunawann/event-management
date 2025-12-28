<?php


namespace Google\Service\Container;

class AcceleratorConfig extends \Google\Model
{
  
  public $acceleratorCount;
  
  public $acceleratorType;
  protected $gpuDriverInstallationConfigType = GPUDriverInstallationConfig::class;
  protected $gpuDriverInstallationConfigDataType = '';
  
  public $gpuPartitionSize;
  protected $gpuSharingConfigType = GPUSharingConfig::class;
  protected $gpuSharingConfigDataType = '';

  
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
  
  public function setGpuDriverInstallationConfig(GPUDriverInstallationConfig $gpuDriverInstallationConfig)
  {
    $this->gpuDriverInstallationConfig = $gpuDriverInstallationConfig;
  }
  
  public function getGpuDriverInstallationConfig()
  {
    return $this->gpuDriverInstallationConfig;
  }
  
  public function setGpuPartitionSize($gpuPartitionSize)
  {
    $this->gpuPartitionSize = $gpuPartitionSize;
  }
  
  public function getGpuPartitionSize()
  {
    return $this->gpuPartitionSize;
  }
  
  public function setGpuSharingConfig(GPUSharingConfig $gpuSharingConfig)
  {
    $this->gpuSharingConfig = $gpuSharingConfig;
  }
  
  public function getGpuSharingConfig()
  {
    return $this->gpuSharingConfig;
  }
}


class_alias(AcceleratorConfig::class, 'Google_Service_Container_AcceleratorConfig');
