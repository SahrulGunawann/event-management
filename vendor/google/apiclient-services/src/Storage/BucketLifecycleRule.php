<?php


namespace Google\Service\Storage;

class BucketLifecycleRule extends \Google\Model
{
  protected $actionType = BucketLifecycleRuleAction::class;
  protected $actionDataType = '';
  protected $conditionType = BucketLifecycleRuleCondition::class;
  protected $conditionDataType = '';

  
  public function setAction(BucketLifecycleRuleAction $action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setCondition(BucketLifecycleRuleCondition $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
}


class_alias(BucketLifecycleRule::class, 'Google_Service_Storage_BucketLifecycleRule');
