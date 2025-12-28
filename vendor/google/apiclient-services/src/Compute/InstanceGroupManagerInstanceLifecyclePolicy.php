<?php


namespace Google\Service\Compute;

class InstanceGroupManagerInstanceLifecyclePolicy extends \Google\Model
{
  
  public const DEFAULT_ACTION_ON_FAILURE_DO_NOTHING = 'DO_NOTHING';
  
  public const DEFAULT_ACTION_ON_FAILURE_REPAIR = 'REPAIR';
  public const FORCE_UPDATE_ON_REPAIR_NO = 'NO';
  public const FORCE_UPDATE_ON_REPAIR_YES = 'YES';
  
  public $defaultActionOnFailure;
  
  public $forceUpdateOnRepair;

  
  public function setDefaultActionOnFailure($defaultActionOnFailure)
  {
    $this->defaultActionOnFailure = $defaultActionOnFailure;
  }
  
  public function getDefaultActionOnFailure()
  {
    return $this->defaultActionOnFailure;
  }
  
  public function setForceUpdateOnRepair($forceUpdateOnRepair)
  {
    $this->forceUpdateOnRepair = $forceUpdateOnRepair;
  }
  
  public function getForceUpdateOnRepair()
  {
    return $this->forceUpdateOnRepair;
  }
}


class_alias(InstanceGroupManagerInstanceLifecyclePolicy::class, 'Google_Service_Compute_InstanceGroupManagerInstanceLifecyclePolicy');
