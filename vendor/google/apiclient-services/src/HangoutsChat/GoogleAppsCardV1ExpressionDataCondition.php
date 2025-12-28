<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1ExpressionDataCondition extends \Google\Model
{
  
  public const CONDITION_TYPE_CONDITION_TYPE_UNSPECIFIED = 'CONDITION_TYPE_UNSPECIFIED';
  
  public const CONDITION_TYPE_EXPRESSION_EVALUATION_SUCCESS = 'EXPRESSION_EVALUATION_SUCCESS';
  
  public const CONDITION_TYPE_EXPRESSION_EVALUATION_FAILURE = 'EXPRESSION_EVALUATION_FAILURE';
  
  public $conditionType;

  
  public function setConditionType($conditionType)
  {
    $this->conditionType = $conditionType;
  }
  
  public function getConditionType()
  {
    return $this->conditionType;
  }
}


class_alias(GoogleAppsCardV1ExpressionDataCondition::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1ExpressionDataCondition');
