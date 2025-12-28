<?php


namespace Google\Service\Compute;

class AutoscalingPolicyLoadBalancingUtilization extends \Google\Model
{
  
  public $utilizationTarget;

  public function setUtilizationTarget($utilizationTarget)
  {
    $this->utilizationTarget = $utilizationTarget;
  }
  public function getUtilizationTarget()
  {
    return $this->utilizationTarget;
  }
}


class_alias(AutoscalingPolicyLoadBalancingUtilization::class, 'Google_Service_Compute_AutoscalingPolicyLoadBalancingUtilization');
