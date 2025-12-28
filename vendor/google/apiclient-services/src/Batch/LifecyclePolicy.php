<?php


namespace Google\Service\Batch;

class LifecyclePolicy extends \Google\Model
{
  
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  
  public const ACTION_RETRY_TASK = 'RETRY_TASK';
  
  public const ACTION_FAIL_TASK = 'FAIL_TASK';
  
  public $action;
  protected $actionConditionType = ActionCondition::class;
  protected $actionConditionDataType = '';

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setActionCondition(ActionCondition $actionCondition)
  {
    $this->actionCondition = $actionCondition;
  }
  
  public function getActionCondition()
  {
    return $this->actionCondition;
  }
}


class_alias(LifecyclePolicy::class, 'Google_Service_Batch_LifecyclePolicy');
