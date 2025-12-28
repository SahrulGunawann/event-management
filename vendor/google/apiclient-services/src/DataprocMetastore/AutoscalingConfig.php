<?php


namespace Google\Service\DataprocMetastore;

class AutoscalingConfig extends \Google\Model
{
  
  public $autoscalingEnabled;
  
  public $autoscalingFactor;
  protected $limitConfigType = LimitConfig::class;
  protected $limitConfigDataType = '';

  
  public function setAutoscalingEnabled($autoscalingEnabled)
  {
    $this->autoscalingEnabled = $autoscalingEnabled;
  }
  
  public function getAutoscalingEnabled()
  {
    return $this->autoscalingEnabled;
  }
  
  public function setAutoscalingFactor($autoscalingFactor)
  {
    $this->autoscalingFactor = $autoscalingFactor;
  }
  
  public function getAutoscalingFactor()
  {
    return $this->autoscalingFactor;
  }
  
  public function setLimitConfig(LimitConfig $limitConfig)
  {
    $this->limitConfig = $limitConfig;
  }
  
  public function getLimitConfig()
  {
    return $this->limitConfig;
  }
}


class_alias(AutoscalingConfig::class, 'Google_Service_DataprocMetastore_AutoscalingConfig');
