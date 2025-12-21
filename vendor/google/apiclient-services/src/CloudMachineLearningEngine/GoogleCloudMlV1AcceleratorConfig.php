<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1AcceleratorConfig extends \Google\Model
{
  
  public const TYPE_ACCELERATOR_TYPE_UNSPECIFIED = 'ACCELERATOR_TYPE_UNSPECIFIED';
  
  public const TYPE_NVIDIA_TESLA_K80 = 'NVIDIA_TESLA_K80';
  
  public const TYPE_NVIDIA_TESLA_P100 = 'NVIDIA_TESLA_P100';
  
  public const TYPE_NVIDIA_TESLA_V100 = 'NVIDIA_TESLA_V100';
  
  public const TYPE_NVIDIA_TESLA_P4 = 'NVIDIA_TESLA_P4';
  
  public const TYPE_NVIDIA_TESLA_T4 = 'NVIDIA_TESLA_T4';
  
  public const TYPE_NVIDIA_TESLA_A100 = 'NVIDIA_TESLA_A100';
  
  public const TYPE_TPU_V2 = 'TPU_V2';
  
  public const TYPE_TPU_V3 = 'TPU_V3';
  
  public const TYPE_TPU_V2_POD = 'TPU_V2_POD';
  
  public const TYPE_TPU_V3_POD = 'TPU_V3_POD';
  
  public const TYPE_TPU_V4_POD = 'TPU_V4_POD';
  
  public $count;
  
  public $type;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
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


class_alias(GoogleCloudMlV1AcceleratorConfig::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1AcceleratorConfig');
