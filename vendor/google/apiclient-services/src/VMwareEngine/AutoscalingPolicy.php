<?php


namespace Google\Service\VMwareEngine;

class AutoscalingPolicy extends \Google\Model
{
  protected $consumedMemoryThresholdsType = Thresholds::class;
  protected $consumedMemoryThresholdsDataType = '';
  protected $cpuThresholdsType = Thresholds::class;
  protected $cpuThresholdsDataType = '';
  protected $grantedMemoryThresholdsType = Thresholds::class;
  protected $grantedMemoryThresholdsDataType = '';
  
  public $nodeTypeId;
  
  public $scaleOutSize;
  protected $storageThresholdsType = Thresholds::class;
  protected $storageThresholdsDataType = '';

  
  public function setConsumedMemoryThresholds(Thresholds $consumedMemoryThresholds)
  {
    $this->consumedMemoryThresholds = $consumedMemoryThresholds;
  }
  
  public function getConsumedMemoryThresholds()
  {
    return $this->consumedMemoryThresholds;
  }
  
  public function setCpuThresholds(Thresholds $cpuThresholds)
  {
    $this->cpuThresholds = $cpuThresholds;
  }
  
  public function getCpuThresholds()
  {
    return $this->cpuThresholds;
  }
  
  public function setGrantedMemoryThresholds(Thresholds $grantedMemoryThresholds)
  {
    $this->grantedMemoryThresholds = $grantedMemoryThresholds;
  }
  
  public function getGrantedMemoryThresholds()
  {
    return $this->grantedMemoryThresholds;
  }
  
  public function setNodeTypeId($nodeTypeId)
  {
    $this->nodeTypeId = $nodeTypeId;
  }
  
  public function getNodeTypeId()
  {
    return $this->nodeTypeId;
  }
  
  public function setScaleOutSize($scaleOutSize)
  {
    $this->scaleOutSize = $scaleOutSize;
  }
  
  public function getScaleOutSize()
  {
    return $this->scaleOutSize;
  }
  
  public function setStorageThresholds(Thresholds $storageThresholds)
  {
    $this->storageThresholds = $storageThresholds;
  }
  
  public function getStorageThresholds()
  {
    return $this->storageThresholds;
  }
}


class_alias(AutoscalingPolicy::class, 'Google_Service_VMwareEngine_AutoscalingPolicy');
