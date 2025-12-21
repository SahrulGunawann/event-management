<?php


namespace Google\Service\CloudDeploy;

class AutomationRun extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_ABORTED = 'ABORTED';
  protected $advanceRolloutOperationType = AdvanceRolloutOperation::class;
  protected $advanceRolloutOperationDataType = '';
  
  public $automationId;
  protected $automationSnapshotType = Automation::class;
  protected $automationSnapshotDataType = '';
  
  public $createTime;
  
  public $etag;
  
  public $expireTime;
  
  public $name;
  protected $policyViolationType = PolicyViolation::class;
  protected $policyViolationDataType = '';
  protected $promoteReleaseOperationType = PromoteReleaseOperation::class;
  protected $promoteReleaseOperationDataType = '';
  protected $repairRolloutOperationType = RepairRolloutOperation::class;
  protected $repairRolloutOperationDataType = '';
  
  public $ruleId;
  
  public $serviceAccount;
  
  public $state;
  
  public $stateDescription;
  
  public $targetId;
  protected $timedPromoteReleaseOperationType = TimedPromoteReleaseOperation::class;
  protected $timedPromoteReleaseOperationDataType = '';
  
  public $updateTime;
  
  public $waitUntilTime;

  
  public function setAdvanceRolloutOperation(AdvanceRolloutOperation $advanceRolloutOperation)
  {
    $this->advanceRolloutOperation = $advanceRolloutOperation;
  }
  
  public function getAdvanceRolloutOperation()
  {
    return $this->advanceRolloutOperation;
  }
  
  public function setAutomationId($automationId)
  {
    $this->automationId = $automationId;
  }
  
  public function getAutomationId()
  {
    return $this->automationId;
  }
  
  public function setAutomationSnapshot(Automation $automationSnapshot)
  {
    $this->automationSnapshot = $automationSnapshot;
  }
  
  public function getAutomationSnapshot()
  {
    return $this->automationSnapshot;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPolicyViolation(PolicyViolation $policyViolation)
  {
    $this->policyViolation = $policyViolation;
  }
  
  public function getPolicyViolation()
  {
    return $this->policyViolation;
  }
  
  public function setPromoteReleaseOperation(PromoteReleaseOperation $promoteReleaseOperation)
  {
    $this->promoteReleaseOperation = $promoteReleaseOperation;
  }
  
  public function getPromoteReleaseOperation()
  {
    return $this->promoteReleaseOperation;
  }
  
  public function setRepairRolloutOperation(RepairRolloutOperation $repairRolloutOperation)
  {
    $this->repairRolloutOperation = $repairRolloutOperation;
  }
  
  public function getRepairRolloutOperation()
  {
    return $this->repairRolloutOperation;
  }
  
  public function setRuleId($ruleId)
  {
    $this->ruleId = $ruleId;
  }
  
  public function getRuleId()
  {
    return $this->ruleId;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateDescription($stateDescription)
  {
    $this->stateDescription = $stateDescription;
  }
  
  public function getStateDescription()
  {
    return $this->stateDescription;
  }
  
  public function setTargetId($targetId)
  {
    $this->targetId = $targetId;
  }
  
  public function getTargetId()
  {
    return $this->targetId;
  }
  
  public function setTimedPromoteReleaseOperation(TimedPromoteReleaseOperation $timedPromoteReleaseOperation)
  {
    $this->timedPromoteReleaseOperation = $timedPromoteReleaseOperation;
  }
  
  public function getTimedPromoteReleaseOperation()
  {
    return $this->timedPromoteReleaseOperation;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setWaitUntilTime($waitUntilTime)
  {
    $this->waitUntilTime = $waitUntilTime;
  }
  
  public function getWaitUntilTime()
  {
    return $this->waitUntilTime;
  }
}


class_alias(AutomationRun::class, 'Google_Service_CloudDeploy_AutomationRun');
