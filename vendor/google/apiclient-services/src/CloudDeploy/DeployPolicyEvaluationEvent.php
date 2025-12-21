<?php


namespace Google\Service\CloudDeploy;

class DeployPolicyEvaluationEvent extends \Google\Collection
{
  
  public const INVOKER_INVOKER_UNSPECIFIED = 'INVOKER_UNSPECIFIED';
  
  public const INVOKER_USER = 'USER';
  
  public const INVOKER_DEPLOY_AUTOMATION = 'DEPLOY_AUTOMATION';
  
  public const VERDICT_POLICY_VERDICT_UNSPECIFIED = 'POLICY_VERDICT_UNSPECIFIED';
  
  public const VERDICT_ALLOWED_BY_POLICY = 'ALLOWED_BY_POLICY';
  
  public const VERDICT_DENIED_BY_POLICY = 'DENIED_BY_POLICY';
  protected $collection_key = 'overrides';
  
  public $allowed;
  
  public $deliveryPipeline;
  
  public $deployPolicy;
  
  public $deployPolicyUid;
  
  public $invoker;
  
  public $message;
  
  public $overrides;
  
  public $pipelineUid;
  
  public $rule;
  
  public $ruleType;
  
  public $target;
  
  public $targetUid;
  
  public $verdict;

  
  public function setAllowed($allowed)
  {
    $this->allowed = $allowed;
  }
  
  public function getAllowed()
  {
    return $this->allowed;
  }
  
  public function setDeliveryPipeline($deliveryPipeline)
  {
    $this->deliveryPipeline = $deliveryPipeline;
  }
  
  public function getDeliveryPipeline()
  {
    return $this->deliveryPipeline;
  }
  
  public function setDeployPolicy($deployPolicy)
  {
    $this->deployPolicy = $deployPolicy;
  }
  
  public function getDeployPolicy()
  {
    return $this->deployPolicy;
  }
  
  public function setDeployPolicyUid($deployPolicyUid)
  {
    $this->deployPolicyUid = $deployPolicyUid;
  }
  
  public function getDeployPolicyUid()
  {
    return $this->deployPolicyUid;
  }
  
  public function setInvoker($invoker)
  {
    $this->invoker = $invoker;
  }
  
  public function getInvoker()
  {
    return $this->invoker;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setOverrides($overrides)
  {
    $this->overrides = $overrides;
  }
  
  public function getOverrides()
  {
    return $this->overrides;
  }
  
  public function setPipelineUid($pipelineUid)
  {
    $this->pipelineUid = $pipelineUid;
  }
  
  public function getPipelineUid()
  {
    return $this->pipelineUid;
  }
  
  public function setRule($rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
  }
  
  public function setRuleType($ruleType)
  {
    $this->ruleType = $ruleType;
  }
  
  public function getRuleType()
  {
    return $this->ruleType;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
  
  public function setTargetUid($targetUid)
  {
    $this->targetUid = $targetUid;
  }
  
  public function getTargetUid()
  {
    return $this->targetUid;
  }
  
  public function setVerdict($verdict)
  {
    $this->verdict = $verdict;
  }
  
  public function getVerdict()
  {
    return $this->verdict;
  }
}


class_alias(DeployPolicyEvaluationEvent::class, 'Google_Service_CloudDeploy_DeployPolicyEvaluationEvent');
