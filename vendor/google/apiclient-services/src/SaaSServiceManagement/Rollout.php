<?php


namespace Google\Service\SaaSServiceManagement;

class Rollout extends \Google\Model
{
  
  public const STATE_ROLLOUT_STATE_UNSPECIFIED = 'ROLLOUT_STATE_UNSPECIFIED';
  
  public const STATE_ROLLOUT_STATE_RUNNING = 'ROLLOUT_STATE_RUNNING';
  
  public const STATE_ROLLOUT_STATE_PAUSED = 'ROLLOUT_STATE_PAUSED';
  
  public const STATE_ROLLOUT_STATE_SUCCEEDED = 'ROLLOUT_STATE_SUCCEEDED';
  
  public const STATE_ROLLOUT_STATE_FAILED = 'ROLLOUT_STATE_FAILED';
  
  public const STATE_ROLLOUT_STATE_CANCELLED = 'ROLLOUT_STATE_CANCELLED';
  
  public const STATE_ROLLOUT_STATE_WAITING = 'ROLLOUT_STATE_WAITING';
  
  public const STATE_ROLLOUT_STATE_CANCELLING = 'ROLLOUT_STATE_CANCELLING';
  
  public const STATE_ROLLOUT_STATE_RESUMING = 'ROLLOUT_STATE_RESUMING';
  
  public const STATE_ROLLOUT_STATE_PAUSING = 'ROLLOUT_STATE_PAUSING';
  
  public $annotations;
  protected $controlType = RolloutControl::class;
  protected $controlDataType = '';
  
  public $createTime;
  
  public $effectiveUnitFilter;
  
  public $endTime;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $parentRollout;
  
  public $release;
  
  public $rolloutKind;
  
  public $rolloutOrchestrationStrategy;
  
  public $rootRollout;
  
  public $startTime;
  
  public $state;
  
  public $stateMessage;
  
  public $stateTransitionTime;
  protected $statsType = RolloutStats::class;
  protected $statsDataType = '';
  
  public $uid;
  
  public $unitFilter;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setControl(RolloutControl $control)
  {
    $this->control = $control;
  }
  
  public function getControl()
  {
    return $this->control;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEffectiveUnitFilter($effectiveUnitFilter)
  {
    $this->effectiveUnitFilter = $effectiveUnitFilter;
  }
  
  public function getEffectiveUnitFilter()
  {
    return $this->effectiveUnitFilter;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParentRollout($parentRollout)
  {
    $this->parentRollout = $parentRollout;
  }
  
  public function getParentRollout()
  {
    return $this->parentRollout;
  }
  
  public function setRelease($release)
  {
    $this->release = $release;
  }
  
  public function getRelease()
  {
    return $this->release;
  }
  
  public function setRolloutKind($rolloutKind)
  {
    $this->rolloutKind = $rolloutKind;
  }
  
  public function getRolloutKind()
  {
    return $this->rolloutKind;
  }
  
  public function setRolloutOrchestrationStrategy($rolloutOrchestrationStrategy)
  {
    $this->rolloutOrchestrationStrategy = $rolloutOrchestrationStrategy;
  }
  
  public function getRolloutOrchestrationStrategy()
  {
    return $this->rolloutOrchestrationStrategy;
  }
  
  public function setRootRollout($rootRollout)
  {
    $this->rootRollout = $rootRollout;
  }
  
  public function getRootRollout()
  {
    return $this->rootRollout;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateMessage($stateMessage)
  {
    $this->stateMessage = $stateMessage;
  }
  
  public function getStateMessage()
  {
    return $this->stateMessage;
  }
  
  public function setStateTransitionTime($stateTransitionTime)
  {
    $this->stateTransitionTime = $stateTransitionTime;
  }
  
  public function getStateTransitionTime()
  {
    return $this->stateTransitionTime;
  }
  
  public function setStats(RolloutStats $stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUnitFilter($unitFilter)
  {
    $this->unitFilter = $unitFilter;
  }
  
  public function getUnitFilter()
  {
    return $this->unitFilter;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Rollout::class, 'Google_Service_SaaSServiceManagement_Rollout');
