<?php


namespace Google\Service\Compute;

class AutoscalingPolicyCpuUtilization extends \Google\Model
{
  
  public const PREDICTIVE_METHOD_NONE = 'NONE';
  
  public const PREDICTIVE_METHOD_OPTIMIZE_AVAILABILITY = 'OPTIMIZE_AVAILABILITY';
  
  public $predictiveMethod;
  
  public $utilizationTarget;

  
  public function setPredictiveMethod($predictiveMethod)
  {
    $this->predictiveMethod = $predictiveMethod;
  }
  
  public function getPredictiveMethod()
  {
    return $this->predictiveMethod;
  }
  public function setUtilizationTarget($utilizationTarget)
  {
    $this->utilizationTarget = $utilizationTarget;
  }
  public function getUtilizationTarget()
  {
    return $this->utilizationTarget;
  }
}


class_alias(AutoscalingPolicyCpuUtilization::class, 'Google_Service_Compute_AutoscalingPolicyCpuUtilization');
