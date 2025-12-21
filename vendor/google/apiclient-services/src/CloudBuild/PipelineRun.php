<?php


namespace Google\Service\CloudBuild;

class PipelineRun extends \Google\Collection
{
  
  public const PIPELINE_RUN_STATUS_PIPELINE_RUN_STATUS_UNSPECIFIED = 'PIPELINE_RUN_STATUS_UNSPECIFIED';
  
  public const PIPELINE_RUN_STATUS_PIPELINE_RUN_CANCELLED = 'PIPELINE_RUN_CANCELLED';
  protected $collection_key = 'workspaces';
  
  public $annotations;
  protected $childReferencesType = ChildStatusReference::class;
  protected $childReferencesDataType = 'array';
  
  public $completionTime;
  protected $conditionsType = GoogleDevtoolsCloudbuildV2Condition::class;
  protected $conditionsDataType = 'array';
  
  public $createTime;
  
  public $etag;
  
  public $finallyStartTime;
  
  public $gcbParams;
  
  public $name;
  protected $paramsType = Param::class;
  protected $paramsDataType = 'array';
  protected $pipelineRefType = PipelineRef::class;
  protected $pipelineRefDataType = '';
  
  public $pipelineRunStatus;
  protected $pipelineSpecType = PipelineSpec::class;
  protected $pipelineSpecDataType = '';
  
  public $pipelineSpecYaml;
  protected $provenanceType = Provenance::class;
  protected $provenanceDataType = '';
  
  public $record;
  protected $resolvedPipelineSpecType = PipelineSpec::class;
  protected $resolvedPipelineSpecDataType = '';
  protected $resultsType = PipelineRunResult::class;
  protected $resultsDataType = 'array';
  protected $securityType = Security::class;
  protected $securityDataType = '';
  
  public $serviceAccount;
  protected $skippedTasksType = SkippedTask::class;
  protected $skippedTasksDataType = 'array';
  
  public $startTime;
  protected $timeoutsType = TimeoutFields::class;
  protected $timeoutsDataType = '';
  
  public $uid;
  
  public $updateTime;
  protected $workerType = Worker::class;
  protected $workerDataType = '';
  
  public $workerPool;
  
  public $workflow;
  protected $workspacesType = WorkspaceBinding::class;
  protected $workspacesDataType = 'array';

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setChildReferences($childReferences)
  {
    $this->childReferences = $childReferences;
  }
  
  public function getChildReferences()
  {
    return $this->childReferences;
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
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFinallyStartTime($finallyStartTime)
  {
    $this->finallyStartTime = $finallyStartTime;
  }
  
  public function getFinallyStartTime()
  {
    return $this->finallyStartTime;
  }
  
  public function setGcbParams($gcbParams)
  {
    $this->gcbParams = $gcbParams;
  }
  
  public function getGcbParams()
  {
    return $this->gcbParams;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setPipelineRef(PipelineRef $pipelineRef)
  {
    $this->pipelineRef = $pipelineRef;
  }
  
  public function getPipelineRef()
  {
    return $this->pipelineRef;
  }
  
  public function setPipelineRunStatus($pipelineRunStatus)
  {
    $this->pipelineRunStatus = $pipelineRunStatus;
  }
  
  public function getPipelineRunStatus()
  {
    return $this->pipelineRunStatus;
  }
  
  public function setPipelineSpec(PipelineSpec $pipelineSpec)
  {
    $this->pipelineSpec = $pipelineSpec;
  }
  
  public function getPipelineSpec()
  {
    return $this->pipelineSpec;
  }
  
  public function setPipelineSpecYaml($pipelineSpecYaml)
  {
    $this->pipelineSpecYaml = $pipelineSpecYaml;
  }
  
  public function getPipelineSpecYaml()
  {
    return $this->pipelineSpecYaml;
  }
  
  public function setProvenance(Provenance $provenance)
  {
    $this->provenance = $provenance;
  }
  
  public function getProvenance()
  {
    return $this->provenance;
  }
  
  public function setRecord($record)
  {
    $this->record = $record;
  }
  
  public function getRecord()
  {
    return $this->record;
  }
  
  public function setResolvedPipelineSpec(PipelineSpec $resolvedPipelineSpec)
  {
    $this->resolvedPipelineSpec = $resolvedPipelineSpec;
  }
  
  public function getResolvedPipelineSpec()
  {
    return $this->resolvedPipelineSpec;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
  
  public function setSecurity(Security $security)
  {
    $this->security = $security;
  }
  
  public function getSecurity()
  {
    return $this->security;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setSkippedTasks($skippedTasks)
  {
    $this->skippedTasks = $skippedTasks;
  }
  
  public function getSkippedTasks()
  {
    return $this->skippedTasks;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setTimeouts(TimeoutFields $timeouts)
  {
    $this->timeouts = $timeouts;
  }
  
  public function getTimeouts()
  {
    return $this->timeouts;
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
  
  public function setWorker(Worker $worker)
  {
    $this->worker = $worker;
  }
  
  public function getWorker()
  {
    return $this->worker;
  }
  
  public function setWorkerPool($workerPool)
  {
    $this->workerPool = $workerPool;
  }
  
  public function getWorkerPool()
  {
    return $this->workerPool;
  }
  
  public function setWorkflow($workflow)
  {
    $this->workflow = $workflow;
  }
  
  public function getWorkflow()
  {
    return $this->workflow;
  }
  
  public function setWorkspaces($workspaces)
  {
    $this->workspaces = $workspaces;
  }
  
  public function getWorkspaces()
  {
    return $this->workspaces;
  }
}


class_alias(PipelineRun::class, 'Google_Service_CloudBuild_PipelineRun');
