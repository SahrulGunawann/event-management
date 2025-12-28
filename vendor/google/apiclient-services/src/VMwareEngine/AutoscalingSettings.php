<?php


namespace Google\Service\VMwareEngine;

class AutoscalingSettings extends \Google\Model
{
  protected $autoscalingPoliciesType = AutoscalingPolicy::class;
  protected $autoscalingPoliciesDataType = 'map';
  
  public $coolDownPeriod;
  
  public $maxClusterNodeCount;
  
  public $minClusterNodeCount;

  
  public function setAutoscalingPolicies($autoscalingPolicies)
  {
    $this->autoscalingPolicies = $autoscalingPolicies;
  }
  
  public function getAutoscalingPolicies()
  {
    return $this->autoscalingPolicies;
  }
  
  public function setCoolDownPeriod($coolDownPeriod)
  {
    $this->coolDownPeriod = $coolDownPeriod;
  }
  
  public function getCoolDownPeriod()
  {
    return $this->coolDownPeriod;
  }
  
  public function setMaxClusterNodeCount($maxClusterNodeCount)
  {
    $this->maxClusterNodeCount = $maxClusterNodeCount;
  }
  
  public function getMaxClusterNodeCount()
  {
    return $this->maxClusterNodeCount;
  }
  
  public function setMinClusterNodeCount($minClusterNodeCount)
  {
    $this->minClusterNodeCount = $minClusterNodeCount;
  }
  
  public function getMinClusterNodeCount()
  {
    return $this->minClusterNodeCount;
  }
}


class_alias(AutoscalingSettings::class, 'Google_Service_VMwareEngine_AutoscalingSettings');
