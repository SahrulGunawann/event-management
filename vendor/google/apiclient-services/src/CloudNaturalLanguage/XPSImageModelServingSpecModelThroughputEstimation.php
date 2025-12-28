<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSImageModelServingSpecModelThroughputEstimation extends \Google\Model
{
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_NVIDIA_TESLA_K80 = 'NVIDIA_TESLA_K80';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_NVIDIA_TESLA_P100 = 'NVIDIA_TESLA_P100';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_NVIDIA_TESLA_V100 = 'NVIDIA_TESLA_V100';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_NVIDIA_TESLA_P4 = 'NVIDIA_TESLA_P4';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_NVIDIA_TESLA_T4 = 'NVIDIA_TESLA_T4';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_NVIDIA_TESLA_A100 = 'NVIDIA_TESLA_A100';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_NVIDIA_A100_80GB = 'NVIDIA_A100_80GB';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_NVIDIA_L4 = 'NVIDIA_L4';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_NVIDIA_H100_80GB = 'NVIDIA_H100_80GB';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_NVIDIA_H100_MEGA_80GB = 'NVIDIA_H100_MEGA_80GB';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_NVIDIA_H200_141GB = 'NVIDIA_H200_141GB';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_NVIDIA_B200 = 'NVIDIA_B200';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_NVIDIA_GB200 = 'NVIDIA_GB200';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_TPU_V2 = 'TPU_V2';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_TPU_V3 = 'TPU_V3';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_TPU_V4_POD = 'TPU_V4_POD';
  
  public const COMPUTE_ENGINE_ACCELERATOR_TYPE_TPU_V5_LITEPOD = 'TPU_V5_LITEPOD';
  public const SERVOMATIC_PARTITION_TYPE_PARTITION_TYPE_UNSPECIFIED = 'PARTITION_TYPE_UNSPECIFIED';
  
  public const SERVOMATIC_PARTITION_TYPE_PARTITION_ZERO = 'PARTITION_ZERO';
  
  public const SERVOMATIC_PARTITION_TYPE_PARTITION_REDUCED_HOMING = 'PARTITION_REDUCED_HOMING';
  
  public const SERVOMATIC_PARTITION_TYPE_PARTITION_JELLYFISH = 'PARTITION_JELLYFISH';
  
  public const SERVOMATIC_PARTITION_TYPE_PARTITION_CPU = 'PARTITION_CPU';
  
  public const SERVOMATIC_PARTITION_TYPE_PARTITION_CUSTOM_STORAGE_CPU = 'PARTITION_CUSTOM_STORAGE_CPU';
  
  public $computeEngineAcceleratorType;
  
  public $latencyInMilliseconds;
  
  public $nodeQps;
  
  public $servomaticPartitionType;

  
  public function setComputeEngineAcceleratorType($computeEngineAcceleratorType)
  {
    $this->computeEngineAcceleratorType = $computeEngineAcceleratorType;
  }
  
  public function getComputeEngineAcceleratorType()
  {
    return $this->computeEngineAcceleratorType;
  }
  public function setLatencyInMilliseconds($latencyInMilliseconds)
  {
    $this->latencyInMilliseconds = $latencyInMilliseconds;
  }
  public function getLatencyInMilliseconds()
  {
    return $this->latencyInMilliseconds;
  }
  public function setNodeQps($nodeQps)
  {
    $this->nodeQps = $nodeQps;
  }
  public function getNodeQps()
  {
    return $this->nodeQps;
  }
  
  public function setServomaticPartitionType($servomaticPartitionType)
  {
    $this->servomaticPartitionType = $servomaticPartitionType;
  }
  
  public function getServomaticPartitionType()
  {
    return $this->servomaticPartitionType;
  }
}


class_alias(XPSImageModelServingSpecModelThroughputEstimation::class, 'Google_Service_CloudNaturalLanguage_XPSImageModelServingSpecModelThroughputEstimation');
