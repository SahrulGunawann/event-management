<?php


namespace Google\Service\Container;

class GPUSharingConfig extends \Google\Model
{
  
  public const GPU_SHARING_STRATEGY_GPU_SHARING_STRATEGY_UNSPECIFIED = 'GPU_SHARING_STRATEGY_UNSPECIFIED';
  
  public const GPU_SHARING_STRATEGY_TIME_SHARING = 'TIME_SHARING';
  
  public const GPU_SHARING_STRATEGY_MPS = 'MPS';
  
  public $gpuSharingStrategy;
  
  public $maxSharedClientsPerGpu;

  
  public function setGpuSharingStrategy($gpuSharingStrategy)
  {
    $this->gpuSharingStrategy = $gpuSharingStrategy;
  }
  
  public function getGpuSharingStrategy()
  {
    return $this->gpuSharingStrategy;
  }
  
  public function setMaxSharedClientsPerGpu($maxSharedClientsPerGpu)
  {
    $this->maxSharedClientsPerGpu = $maxSharedClientsPerGpu;
  }
  
  public function getMaxSharedClientsPerGpu()
  {
    return $this->maxSharedClientsPerGpu;
  }
}


class_alias(GPUSharingConfig::class, 'Google_Service_Container_GPUSharingConfig');
