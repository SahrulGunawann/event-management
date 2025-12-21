<?php


namespace Google\Service\AIPlatformNotebooks;

class AcceleratorConfig extends \Google\Model
{
  
  public const TYPE_ACCELERATOR_TYPE_UNSPECIFIED = 'ACCELERATOR_TYPE_UNSPECIFIED';
  
  public const TYPE_NVIDIA_TESLA_P100 = 'NVIDIA_TESLA_P100';
  
  public const TYPE_NVIDIA_TESLA_V100 = 'NVIDIA_TESLA_V100';
  
  public const TYPE_NVIDIA_TESLA_P4 = 'NVIDIA_TESLA_P4';
  
  public const TYPE_NVIDIA_TESLA_T4 = 'NVIDIA_TESLA_T4';
  
  public const TYPE_NVIDIA_TESLA_A100 = 'NVIDIA_TESLA_A100';
  
  public const TYPE_NVIDIA_A100_80GB = 'NVIDIA_A100_80GB';
  
  public const TYPE_NVIDIA_L4 = 'NVIDIA_L4';
  
  public const TYPE_NVIDIA_H100_80GB = 'NVIDIA_H100_80GB';
  
  public const TYPE_NVIDIA_H100_MEGA_80GB = 'NVIDIA_H100_MEGA_80GB';
  
  public const TYPE_NVIDIA_H200_141GB = 'NVIDIA_H200_141GB';
  
  public const TYPE_NVIDIA_TESLA_T4_VWS = 'NVIDIA_TESLA_T4_VWS';
  
  public const TYPE_NVIDIA_TESLA_P100_VWS = 'NVIDIA_TESLA_P100_VWS';
  
  public const TYPE_NVIDIA_TESLA_P4_VWS = 'NVIDIA_TESLA_P4_VWS';
  
  public const TYPE_NVIDIA_B200 = 'NVIDIA_B200';
  
  public $coreCount;
  
  public $type;

  
  public function setCoreCount($coreCount)
  {
    $this->coreCount = $coreCount;
  }
  
  public function getCoreCount()
  {
    return $this->coreCount;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(AcceleratorConfig::class, 'Google_Service_AIPlatformNotebooks_AcceleratorConfig');
