<?php


namespace Google\Service\BigtableAdmin;

class ClusterAutoscalingConfig extends \Google\Model
{
  protected $autoscalingLimitsType = AutoscalingLimits::class;
  protected $autoscalingLimitsDataType = '';
  protected $autoscalingTargetsType = AutoscalingTargets::class;
  protected $autoscalingTargetsDataType = '';

  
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


class_alias(ClusterAutoscalingConfig::class, 'Google_Service_BigtableAdmin_ClusterAutoscalingConfig');
