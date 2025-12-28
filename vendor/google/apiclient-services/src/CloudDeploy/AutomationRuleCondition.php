<?php


namespace Google\Service\CloudDeploy;

class AutomationRuleCondition extends \Google\Model
{
  protected $targetsPresentConditionType = TargetsPresentCondition::class;
  protected $targetsPresentConditionDataType = '';
  protected $timedPromoteReleaseConditionType = TimedPromoteReleaseCondition::class;
  protected $timedPromoteReleaseConditionDataType = '';

  
  public function setTargetsPresentCondition(TargetsPresentCondition $targetsPresentCondition)
  {
    $this->targetsPresentCondition = $targetsPresentCondition;
  }
  
  public function getTargetsPresentCondition()
  {
    return $this->targetsPresentCondition;
  }
  
  public function setTimedPromoteReleaseCondition(TimedPromoteReleaseCondition $timedPromoteReleaseCondition)
  {
    $this->timedPromoteReleaseCondition = $timedPromoteReleaseCondition;
  }
  
  public function getTimedPromoteReleaseCondition()
  {
    return $this->timedPromoteReleaseCondition;
  }
}


class_alias(AutomationRuleCondition::class, 'Google_Service_CloudDeploy_AutomationRuleCondition');
