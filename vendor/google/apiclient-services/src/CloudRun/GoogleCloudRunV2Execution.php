<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2Execution extends \Google\Collection
{
  
  public const LAUNCH_STAGE_LAUNCH_STAGE_UNSPECIFIED = 'LAUNCH_STAGE_UNSPECIFIED';
  
  public const LAUNCH_STAGE_UNIMPLEMENTED = 'UNIMPLEMENTED';
  
  public const LAUNCH_STAGE_PRELAUNCH = 'PRELAUNCH';
  
  public const LAUNCH_STAGE_EARLY_ACCESS = 'EARLY_ACCESS';
  
  public const LAUNCH_STAGE_ALPHA = 'ALPHA';
  
  public const LAUNCH_STAGE_BETA = 'BETA';
  
  public const LAUNCH_STAGE_GA = 'GA';
  
  public const LAUNCH_STAGE_DEPRECATED = 'DEPRECATED';
  protected $collection_key = 'conditions';
  
  public $annotations;
  
  public $cancelledCount;
  
  public $completionTime;
  protected $conditionsType = GoogleCloudRunV2Condition::class;
  protected $conditionsDataType = 'array';
  
  public $createTime;
  
  public $creator;
  
  public $deleteTime;
  
  public $etag;
  
  public $expireTime;
  
  public $failedCount;
  
  public $generation;
  
  public $job;
  
  public $labels;
  
  public $launchStage;
  
  public $logUri;
  
  public $name;
  
  public $observedGeneration;
  
  public $parallelism;
  
  public $reconciling;
  
  public $retriedCount;
  
  public $runningCount;
  
  public $satisfiesPzs;
  
  public $startTime;
  
  public $succeededCount;
  
  public $taskCount;
  protected $templateType = GoogleCloudRunV2TaskTemplate::class;
  protected $templateDataType = '';
  
  public $uid;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCancelledCount($cancelledCount)
  {
    $this->cancelledCount = $cancelledCount;
  }
  
  public function getCancelledCount()
  {
    return $this->cancelledCount;
  }
  
  public function setCompletionTime($completionTime)
  {
    $this->completionTime = $completionTime;
  }
  
  public function getCompletionTime()
  {
    return $this->completionTime;
  }
  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreator($creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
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
  
  public function setFailedCount($failedCount)
  {
    $this->failedCount = $failedCount;
  }
  
  public function getFailedCount()
  {
    return $this->failedCount;
  }
  
  public function setGeneration($generation)
  {
    $this->generation = $generation;
  }
  
  public function getGeneration()
  {
    return $this->generation;
  }
  
  public function setJob($job)
  {
    $this->job = $job;
  }
  
  public function getJob()
  {
    return $this->job;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLaunchStage($launchStage)
  {
    $this->launchStage = $launchStage;
  }
  
  public function getLaunchStage()
  {
    return $this->launchStage;
  }
  
  public function setLogUri($logUri)
  {
    $this->logUri = $logUri;
  }
  
  public function getLogUri()
  {
    return $this->logUri;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObservedGeneration($observedGeneration)
  {
    $this->observedGeneration = $observedGeneration;
  }
  
  public function getObservedGeneration()
  {
    return $this->observedGeneration;
  }
  
  public function setParallelism($parallelism)
  {
    $this->parallelism = $parallelism;
  }
  
  public function getParallelism()
  {
    return $this->parallelism;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setRetriedCount($retriedCount)
  {
    $this->retriedCount = $retriedCount;
  }
  
  public function getRetriedCount()
  {
    return $this->retriedCount;
  }
  
  public function setRunningCount($runningCount)
  {
    $this->runningCount = $runningCount;
  }
  
  public function getRunningCount()
  {
    return $this->runningCount;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setSucceededCount($succeededCount)
  {
    $this->succeededCount = $succeededCount;
  }
  
  public function getSucceededCount()
  {
    return $this->succeededCount;
  }
  
  public function setTaskCount($taskCount)
  {
    $this->taskCount = $taskCount;
  }
  
  public function getTaskCount()
  {
    return $this->taskCount;
  }
  
  public function setTemplate(GoogleCloudRunV2TaskTemplate $template)
  {
    $this->template = $template;
  }
  
  public function getTemplate()
  {
    return $this->template;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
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


class_alias(GoogleCloudRunV2Execution::class, 'Google_Service_CloudRun_GoogleCloudRunV2Execution');
