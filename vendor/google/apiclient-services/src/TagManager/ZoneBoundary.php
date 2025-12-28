<?php


namespace Google\Service\TagManager;

class ZoneBoundary extends \Google\Collection
{
  protected $collection_key = 'customEvaluationTriggerId';
  protected $conditionType = Condition::class;
  protected $conditionDataType = 'array';
  
  public $customEvaluationTriggerId;

  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setCustomEvaluationTriggerId($customEvaluationTriggerId)
  {
    $this->customEvaluationTriggerId = $customEvaluationTriggerId;
  }
  
  public function getCustomEvaluationTriggerId()
  {
    return $this->customEvaluationTriggerId;
  }
}


class_alias(ZoneBoundary::class, 'Google_Service_TagManager_ZoneBoundary');
