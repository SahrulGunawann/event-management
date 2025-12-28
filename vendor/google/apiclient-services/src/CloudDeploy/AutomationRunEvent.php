<?php


namespace Google\Service\CloudDeploy;

class AutomationRunEvent extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_TYPE_PUBSUB_NOTIFICATION_FAILURE = 'TYPE_PUBSUB_NOTIFICATION_FAILURE';
  
  public const TYPE_TYPE_RESOURCE_STATE_CHANGE = 'TYPE_RESOURCE_STATE_CHANGE';
  
  public const TYPE_TYPE_PROCESS_ABORTED = 'TYPE_PROCESS_ABORTED';
  
  public const TYPE_TYPE_RESTRICTION_VIOLATED = 'TYPE_RESTRICTION_VIOLATED';
  
  public const TYPE_TYPE_RESOURCE_DELETED = 'TYPE_RESOURCE_DELETED';
  
  public const TYPE_TYPE_ROLLOUT_UPDATE = 'TYPE_ROLLOUT_UPDATE';
  
  public const TYPE_TYPE_DEPLOY_POLICY_EVALUATION = 'TYPE_DEPLOY_POLICY_EVALUATION';
  
  public const TYPE_TYPE_RENDER_STATUES_CHANGE = 'TYPE_RENDER_STATUES_CHANGE';
  
  public $automationId;
  
  public $automationRun;
  
  public $destinationTargetId;
  
  public $message;
  
  public $pipelineUid;
  
  public $ruleId;
  
  public $type;

  
  public function setAutomationId($automationId)
  {
    $this->automationId = $automationId;
  }
  
  public function getAutomationId()
  {
    return $this->automationId;
  }
  
  public function setAutomationRun($automationRun)
  {
    $this->automationRun = $automationRun;
  }
  
  public function getAutomationRun()
  {
    return $this->automationRun;
  }
  
  public function setDestinationTargetId($destinationTargetId)
  {
    $this->destinationTargetId = $destinationTargetId;
  }
  
  public function getDestinationTargetId()
  {
    return $this->destinationTargetId;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setPipelineUid($pipelineUid)
  {
    $this->pipelineUid = $pipelineUid;
  }
  
  public function getPipelineUid()
  {
    return $this->pipelineUid;
  }
  
  public function setRuleId($ruleId)
  {
    $this->ruleId = $ruleId;
  }
  
  public function getRuleId()
  {
    return $this->ruleId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(AutomationRunEvent::class, 'Google_Service_CloudDeploy_AutomationRunEvent');
