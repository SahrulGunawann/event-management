<?php


namespace Google\Service\DataprocMetastore;

class ScalingConfig extends \Google\Model
{
  protected $autoscalingConfigType = AutoscalingConfig::class;
  protected $autoscalingConfigDataType = '';
  
  public $instanceSize;
  
  public $scalingFactor;

  
  public function setAutoscalingConfig(AutoscalingConfig $autoscalingConfig)
  {
    $this->autoscalingConfig = $autoscalingConfig;
  }
  
  public function getAutoscalingConfig()
  {
    return $this->autoscalingConfig;
  }
  
  public function setInstanceSize($instanceSize)
  {
    $this->instanceSize = $instanceSize;
  }
  
  public function getInstanceSize()
  {
    return $this->instanceSize;
  }
  
  public function setScalingFactor($scalingFactor)
  {
    $this->scalingFactor = $scalingFactor;
  }
  
  public function getScalingFactor()
  {
    return $this->scalingFactor;
  }
}


class_alias(ScalingConfig::class, 'Google_Service_DataprocMetastore_ScalingConfig');
