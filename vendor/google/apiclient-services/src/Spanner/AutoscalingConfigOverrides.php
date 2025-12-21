<?php


namespace Google\Service\Spanner;

class AutoscalingConfigOverrides extends \Google\Model
{
  protected $autoscalingLimitsType = AutoscalingLimits::class;
  protected $autoscalingLimitsDataType = '';
  
  public $autoscalingTargetHighPriorityCpuUtilizationPercent;

  
  public function setAutoscalingLimits(AutoscalingLimits $autoscalingLimits)
  {
    $this->autoscalingLimits = $autoscalingLimits;
  }
  
  public function getAutoscalingLimits()
  {
    return $this->autoscalingLimits;
  }
  
  public function setAutoscalingTargetHighPriorityCpuUtilizationPercent($autoscalingTargetHighPriorityCpuUtilizationPercent)
  {
    $this->autoscalingTargetHighPriorityCpuUtilizationPercent = $autoscalingTargetHighPriorityCpuUtilizationPercent;
  }
  
  public function getAutoscalingTargetHighPriorityCpuUtilizationPercent()
  {
    return $this->autoscalingTargetHighPriorityCpuUtilizationPercent;
  }
}


class_alias(AutoscalingConfigOverrides::class, 'Google_Service_Spanner_AutoscalingConfigOverrides');
