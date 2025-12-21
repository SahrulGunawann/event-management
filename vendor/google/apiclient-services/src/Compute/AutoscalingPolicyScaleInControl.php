<?php


namespace Google\Service\Compute;

class AutoscalingPolicyScaleInControl extends \Google\Model
{
  protected $maxScaledInReplicasType = FixedOrPercent::class;
  protected $maxScaledInReplicasDataType = '';
  
  public $timeWindowSec;

  
  public function setMaxScaledInReplicas(FixedOrPercent $maxScaledInReplicas)
  {
    $this->maxScaledInReplicas = $maxScaledInReplicas;
  }
  
  public function getMaxScaledInReplicas()
  {
    return $this->maxScaledInReplicas;
  }
  
  public function setTimeWindowSec($timeWindowSec)
  {
    $this->timeWindowSec = $timeWindowSec;
  }
  
  public function getTimeWindowSec()
  {
    return $this->timeWindowSec;
  }
}


class_alias(AutoscalingPolicyScaleInControl::class, 'Google_Service_Compute_AutoscalingPolicyScaleInControl');
