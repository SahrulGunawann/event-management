<?php


namespace Google\Service\Spanner;

class AutoscalingConfig extends \Google\Collection
{
  protected $collection_key = 'asymmetricAutoscalingOptions';
  protected $asymmetricAutoscalingOptionsType = AsymmetricAutoscalingOption::class;
  protected $asymmetricAutoscalingOptionsDataType = 'array';
  protected $autoscalingLimitsType = AutoscalingLimits::class;
  protected $autoscalingLimitsDataType = '';
  protected $autoscalingTargetsType = AutoscalingTargets::class;
  protected $autoscalingTargetsDataType = '';

  
  public function setAsymmetricAutoscalingOptions($asymmetricAutoscalingOptions)
  {
    $this->asymmetricAutoscalingOptions = $asymmetricAutoscalingOptions;
  }
  
  public function getAsymmetricAutoscalingOptions()
  {
    return $this->asymmetricAutoscalingOptions;
  }
  
  public function setAutoscalingLimits(AutoscalingLimits $autoscalingLimits)
  {
    $this->autoscalingLimits = $autoscalingLimits;
  }
  
  public function getAutoscalingLimits()
  {
    return $this->autoscalingLimits;
  }
  
  public function setAutoscalingTargets(AutoscalingTargets $autoscalingTargets)
  {
    $this->autoscalingTargets = $autoscalingTargets;
  }
  
  public function getAutoscalingTargets()
  {
    return $this->autoscalingTargets;
  }
}


class_alias(AutoscalingConfig::class, 'Google_Service_Spanner_AutoscalingConfig');
