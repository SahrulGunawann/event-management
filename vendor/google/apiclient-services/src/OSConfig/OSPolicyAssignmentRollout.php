<?php


namespace Google\Service\OSConfig;

class OSPolicyAssignmentRollout extends \Google\Model
{
  protected $disruptionBudgetType = FixedOrPercent::class;
  protected $disruptionBudgetDataType = '';
  
  public $minWaitDuration;

  
  public function setDisruptionBudget(FixedOrPercent $disruptionBudget)
  {
    $this->disruptionBudget = $disruptionBudget;
  }
  
  public function getDisruptionBudget()
  {
    return $this->disruptionBudget;
  }
  
  public function setMinWaitDuration($minWaitDuration)
  {
    $this->minWaitDuration = $minWaitDuration;
  }
  
  public function getMinWaitDuration()
  {
    return $this->minWaitDuration;
  }
}


class_alias(OSPolicyAssignmentRollout::class, 'Google_Service_OSConfig_OSPolicyAssignmentRollout');
