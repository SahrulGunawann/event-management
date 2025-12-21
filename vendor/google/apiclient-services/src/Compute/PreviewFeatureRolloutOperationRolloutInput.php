<?php


namespace Google\Service\Compute;

class PreviewFeatureRolloutOperationRolloutInput extends \Google\Model
{
  public const PREDEFINED_ROLLOUT_PLAN_ROLLOUT_PLAN_FAST_ROLLOUT = 'ROLLOUT_PLAN_FAST_ROLLOUT';
  public const PREDEFINED_ROLLOUT_PLAN_ROLLOUT_PLAN_TWO_DAY_ROLLOUT = 'ROLLOUT_PLAN_TWO_DAY_ROLLOUT';
  public const PREDEFINED_ROLLOUT_PLAN_ROLLOUT_PLAN_UNSPECIFIED = 'ROLLOUT_PLAN_UNSPECIFIED';
  
  public $name;
  
  public $predefinedRolloutPlan;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPredefinedRolloutPlan($predefinedRolloutPlan)
  {
    $this->predefinedRolloutPlan = $predefinedRolloutPlan;
  }
  
  public function getPredefinedRolloutPlan()
  {
    return $this->predefinedRolloutPlan;
  }
}


class_alias(PreviewFeatureRolloutOperationRolloutInput::class, 'Google_Service_Compute_PreviewFeatureRolloutOperationRolloutInput');
