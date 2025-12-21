<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1Condition extends \Google\Model
{
  
  public $actionRuleId;
  protected $expressionDataConditionType = GoogleAppsCardV1ExpressionDataCondition::class;
  protected $expressionDataConditionDataType = '';

  
  public function setActionRuleId($actionRuleId)
  {
    $this->actionRuleId = $actionRuleId;
  }
  
  public function getActionRuleId()
  {
    return $this->actionRuleId;
  }
  
  public function setExpressionDataCondition(GoogleAppsCardV1ExpressionDataCondition $expressionDataCondition)
  {
    $this->expressionDataCondition = $expressionDataCondition;
  }
  
  public function getExpressionDataCondition()
  {
    return $this->expressionDataCondition;
  }
}


class_alias(GoogleAppsCardV1Condition::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1Condition');
