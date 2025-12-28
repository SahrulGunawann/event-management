<?php


namespace Google\Service\CloudDeploy;

class Rollout extends \Google\Collection
{
  
  public const APPROVAL_STATE_APPROVAL_STATE_UNSPECIFIED = 'APPROVAL_STATE_UNSPECIFIED';
  
  public const APPROVAL_STATE_NEEDS_APPROVAL = 'NEEDS_APPROVAL';
  
  public const APPROVAL_STATE_DOES_NOT_NEED_APPROVAL = 'DOES_NOT_NEED_APPROVAL';
  
  public const APPROVAL_STATE_APPROVED = 'APPROVED';
  
  public const APPROVAL_STATE_REJECTED = 'REJECTED';
  
  public const DEPLOY_FAILURE_CAUSE_FAILURE_CAUSE_UNSPECIFIED = 'FAILURE_CAUSE_UNSPECIFIED';
  
  public const DEPLOY_FAILURE_CAUSE_CLOUD_BUILD_UNAVAILABLE = 'CLOUD_BUILD_UNAVAILABLE';
  
  public const DEPLOY_FAILURE_CAUSE_EXECUTION_FAILED = 'EXECUTION_FAILED';
  
  public const DEPLOY_FAILURE_CAUSE_DEADLINE_EXCEEDED = 'DEADLINE_EXCEEDED';
  
  public const DEPLOY_FAILURE_CAUSE_RELEASE_FAILED = 'RELEASE_FAILED';
  
  public const DEPLOY_FAILURE_CAUSE_RELEASE_ABANDONED = 'RELEASE_ABANDONED';
  
  public const DEPLOY_FAILURE_CAUSE_VERIFICATION_CONFIG_NOT_FOUND = 'VERIFICATION_CONFIG_NOT_FOUND';
  
  public const DEPLOY_FAILURE_CAUSE_CLOUD_BUILD_REQUEST_FAILED = 'CLOUD_BUILD_REQUEST_FAILED';
  
  public const DEPLOY_FAILURE_CAUSE_OPERATION_FEATURE_NOT_SUPPORTED = 'OPERATION_FEATURE_NOT_SUPPORTED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_PENDING_APPROVAL = 'PENDING_APPROVAL';
  
  public const STATE_APPROVAL_REJECTED = 'APPROVAL_REJECTED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_PENDING_RELEASE = 'PENDING_RELEASE';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_HALTED = 'HALTED';
  protected $collection_key = 'rolledBackByRollouts';
  
  public $activeRepairAutomationRun;
  
  public $annotations;
  
  public $approvalState;
  
  public $approveTime;
  
  public $controllerRollout;
  
  public $createTime;
  
  public $deployEndTime;
  
  public $deployFailureCause;
  
  public $deployStartTime;
  
  public $deployingBuild;
  
  public $description;
  
  public $enqueueTime;
  
  public $etag;
  
  public $failureReason;
  
  public $labels;
  protected $metadataType = Metadata::class;
  protected $metadataDataType = '';
  
  public $name;
  protected $phasesType = Phase::class;
  protected $phasesDataType = 'array';
  
  public $rollbackOfRollout;
  
  public $rolledBackByRollouts;
  
  public $state;
  
  public $targetId;
  
  public $uid;

  
  public function setActiveRepairAutomationRun($activeRepairAutomationRun)
  {
    $this->activeRepairAutomationRun = $activeRepairAutomationRun;
  }
  
  public function getActiveRepairAutomationRun()
  {
    return $this->activeRepairAutomationRun;
  }
  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setApprovalState($approvalState)
  {
    $this->approvalState = $approvalState;
  }
  
  public function getApprovalState()
  {
    return $this->approvalState;
  }
  
  public function setApproveTime($approveTime)
  {
    $this->approveTime = $approveTime;
  }
  
  public function getApproveTime()
  {
    return $this->approveTime;
  }
  
  public function setControllerRollout($controllerRollout)
  {
    $this->controllerRollout = $controllerRollout;
  }
  
  public function getControllerRollout()
  {
    return $this->controllerRollout;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeployEndTime($deployEndTime)
  {
    $this->deployEndTime = $deployEndTime;
  }
  
  public function getDeployEndTime()
  {
    return $this->deployEndTime;
  }
  
  public function setDeployFailureCause($deployFailureCause)
  {
    $this->deployFailureCause = $deployFailureCause;
  }
  
  public function getDeployFailureCause()
  {
    return $this->deployFailureCause;
  }
  
  public function setDeployStartTime($deployStartTime)
  {
    $this->deployStartTime = $deployStartTime;
  }
  
  public function getDeployStartTime()
  {
    return $this->deployStartTime;
  }
  
  public function setDeployingBuild($deployingBuild)
  {
    $this->deployingBuild = $deployingBuild;
  }
  
  public function getDeployingBuild()
  {
    return $this->deployingBuild;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnqueueTime($enqueueTime)
  {
    $this->enqueueTime = $enqueueTime;
  }
  
  public function getEnqueueTime()
  {
    return $this->enqueueTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFailureReason($failureReason)
  {
    $this->failureReason = $failureReason;
  }
  
  public function getFailureReason()
  {
    return $this->failureReason;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMetadata(Metadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPhases($phases)
  {
    $this->phases = $phases;
  }
  
  public function getPhases()
  {
    return $this->phases;
  }
  
  public function setRollbackOfRollout($rollbackOfRollout)
  {
    $this->rollbackOfRollout = $rollbackOfRollout;
  }
  
  public function getRollbackOfRollout()
  {
    return $this->rollbackOfRollout;
  }
  
  public function setRolledBackByRollouts($rolledBackByRollouts)
  {
    $this->rolledBackByRollouts = $rolledBackByRollouts;
  }
  
  public function getRolledBackByRollouts()
  {
    return $this->rolledBackByRollouts;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTargetId($targetId)
  {
    $this->targetId = $targetId;
  }
  
  public function getTargetId()
  {
    return $this->targetId;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(Rollout::class, 'Google_Service_CloudDeploy_Rollout');
