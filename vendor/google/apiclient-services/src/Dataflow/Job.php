<?php


namespace Google\Service\Dataflow;

class Job extends \Google\Collection
{
  
  public const CURRENT_STATE_JOB_STATE_UNKNOWN = 'JOB_STATE_UNKNOWN';
  
  public const CURRENT_STATE_JOB_STATE_STOPPED = 'JOB_STATE_STOPPED';
  
  public const CURRENT_STATE_JOB_STATE_RUNNING = 'JOB_STATE_RUNNING';
  
  public const CURRENT_STATE_JOB_STATE_DONE = 'JOB_STATE_DONE';
  
  public const CURRENT_STATE_JOB_STATE_FAILED = 'JOB_STATE_FAILED';
  
  public const CURRENT_STATE_JOB_STATE_CANCELLED = 'JOB_STATE_CANCELLED';
  
  public const CURRENT_STATE_JOB_STATE_UPDATED = 'JOB_STATE_UPDATED';
  
  public const CURRENT_STATE_JOB_STATE_DRAINING = 'JOB_STATE_DRAINING';
  
  public const CURRENT_STATE_JOB_STATE_DRAINED = 'JOB_STATE_DRAINED';
  
  public const CURRENT_STATE_JOB_STATE_PENDING = 'JOB_STATE_PENDING';
  
  public const CURRENT_STATE_JOB_STATE_CANCELLING = 'JOB_STATE_CANCELLING';
  
  public const CURRENT_STATE_JOB_STATE_QUEUED = 'JOB_STATE_QUEUED';
  
  public const CURRENT_STATE_JOB_STATE_RESOURCE_CLEANING_UP = 'JOB_STATE_RESOURCE_CLEANING_UP';
  
  public const CURRENT_STATE_JOB_STATE_PAUSING = 'JOB_STATE_PAUSING';
  
  public const CURRENT_STATE_JOB_STATE_PAUSED = 'JOB_STATE_PAUSED';
  
  public const REQUESTED_STATE_JOB_STATE_UNKNOWN = 'JOB_STATE_UNKNOWN';
  
  public const REQUESTED_STATE_JOB_STATE_STOPPED = 'JOB_STATE_STOPPED';
  
  public const REQUESTED_STATE_JOB_STATE_RUNNING = 'JOB_STATE_RUNNING';
  
  public const REQUESTED_STATE_JOB_STATE_DONE = 'JOB_STATE_DONE';
  
  public const REQUESTED_STATE_JOB_STATE_FAILED = 'JOB_STATE_FAILED';
  
  public const REQUESTED_STATE_JOB_STATE_CANCELLED = 'JOB_STATE_CANCELLED';
  
  public const REQUESTED_STATE_JOB_STATE_UPDATED = 'JOB_STATE_UPDATED';
  
  public const REQUESTED_STATE_JOB_STATE_DRAINING = 'JOB_STATE_DRAINING';
  
  public const REQUESTED_STATE_JOB_STATE_DRAINED = 'JOB_STATE_DRAINED';
  
  public const REQUESTED_STATE_JOB_STATE_PENDING = 'JOB_STATE_PENDING';
  
  public const REQUESTED_STATE_JOB_STATE_CANCELLING = 'JOB_STATE_CANCELLING';
  
  public const REQUESTED_STATE_JOB_STATE_QUEUED = 'JOB_STATE_QUEUED';
  
  public const REQUESTED_STATE_JOB_STATE_RESOURCE_CLEANING_UP = 'JOB_STATE_RESOURCE_CLEANING_UP';
  
  public const REQUESTED_STATE_JOB_STATE_PAUSING = 'JOB_STATE_PAUSING';
  
  public const REQUESTED_STATE_JOB_STATE_PAUSED = 'JOB_STATE_PAUSED';
  
  public const TYPE_JOB_TYPE_UNKNOWN = 'JOB_TYPE_UNKNOWN';
  
  public const TYPE_JOB_TYPE_BATCH = 'JOB_TYPE_BATCH';
  
  public const TYPE_JOB_TYPE_STREAMING = 'JOB_TYPE_STREAMING';
  protected $collection_key = 'tempFiles';
  
  public $clientRequestId;
  
  public $createTime;
  
  public $createdFromSnapshotId;
  
  public $currentState;
  
  public $currentStateTime;
  protected $environmentType = Environment::class;
  protected $environmentDataType = '';
  protected $executionInfoType = JobExecutionInfo::class;
  protected $executionInfoDataType = '';
  
  public $id;
  protected $jobMetadataType = JobMetadata::class;
  protected $jobMetadataDataType = '';
  
  public $labels;
  
  public $location;
  
  public $name;
  protected $pipelineDescriptionType = PipelineDescription::class;
  protected $pipelineDescriptionDataType = '';
  
  public $projectId;
  
  public $replaceJobId;
  
  public $replacedByJobId;
  
  public $requestedState;
  protected $runtimeUpdatableParamsType = RuntimeUpdatableParams::class;
  protected $runtimeUpdatableParamsDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  protected $serviceResourcesType = ServiceResources::class;
  protected $serviceResourcesDataType = '';
  protected $stageStatesType = ExecutionStageState::class;
  protected $stageStatesDataType = 'array';
  
  public $startTime;
  protected $stepsType = Step::class;
  protected $stepsDataType = 'array';
  
  public $stepsLocation;
  
  public $tempFiles;
  
  public $transformNameMapping;
  
  public $type;

  
  public function setClientRequestId($clientRequestId)
  {
    $this->clientRequestId = $clientRequestId;
  }
  
  public function getClientRequestId()
  {
    return $this->clientRequestId;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreatedFromSnapshotId($createdFromSnapshotId)
  {
    $this->createdFromSnapshotId = $createdFromSnapshotId;
  }
  
  public function getCreatedFromSnapshotId()
  {
    return $this->createdFromSnapshotId;
  }
  
  public function setCurrentState($currentState)
  {
    $this->currentState = $currentState;
  }
  
  public function getCurrentState()
  {
    return $this->currentState;
  }
  
  public function setCurrentStateTime($currentStateTime)
  {
    $this->currentStateTime = $currentStateTime;
  }
  
  public function getCurrentStateTime()
  {
    return $this->currentStateTime;
  }
  
  public function setEnvironment(Environment $environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setExecutionInfo(JobExecutionInfo $executionInfo)
  {
    $this->executionInfo = $executionInfo;
  }
  
  public function getExecutionInfo()
  {
    return $this->executionInfo;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setJobMetadata(JobMetadata $jobMetadata)
  {
    $this->jobMetadata = $jobMetadata;
  }
  
  public function getJobMetadata()
  {
    return $this->jobMetadata;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPipelineDescription(PipelineDescription $pipelineDescription)
  {
    $this->pipelineDescription = $pipelineDescription;
  }
  
  public function getPipelineDescription()
  {
    return $this->pipelineDescription;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setReplaceJobId($replaceJobId)
  {
    $this->replaceJobId = $replaceJobId;
  }
  
  public function getReplaceJobId()
  {
    return $this->replaceJobId;
  }
  
  public function setReplacedByJobId($replacedByJobId)
  {
    $this->replacedByJobId = $replacedByJobId;
  }
  
  public function getReplacedByJobId()
  {
    return $this->replacedByJobId;
  }
  
  public function setRequestedState($requestedState)
  {
    $this->requestedState = $requestedState;
  }
  
  public function getRequestedState()
  {
    return $this->requestedState;
  }
  
  public function setRuntimeUpdatableParams(RuntimeUpdatableParams $runtimeUpdatableParams)
  {
    $this->runtimeUpdatableParams = $runtimeUpdatableParams;
  }
  
  public function getRuntimeUpdatableParams()
  {
    return $this->runtimeUpdatableParams;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setServiceResources(ServiceResources $serviceResources)
  {
    $this->serviceResources = $serviceResources;
  }
  
  public function getServiceResources()
  {
    return $this->serviceResources;
  }
  
  public function setStageStates($stageStates)
  {
    $this->stageStates = $stageStates;
  }
  
  public function getStageStates()
  {
    return $this->stageStates;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setSteps($steps)
  {
    $this->steps = $steps;
  }
  
  public function getSteps()
  {
    return $this->steps;
  }
  
  public function setStepsLocation($stepsLocation)
  {
    $this->stepsLocation = $stepsLocation;
  }
  
  public function getStepsLocation()
  {
    return $this->stepsLocation;
  }
  
  public function setTempFiles($tempFiles)
  {
    $this->tempFiles = $tempFiles;
  }
  
  public function getTempFiles()
  {
    return $this->tempFiles;
  }
  
  public function setTransformNameMapping($transformNameMapping)
  {
    $this->transformNameMapping = $transformNameMapping;
  }
  
  public function getTransformNameMapping()
  {
    return $this->transformNameMapping;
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


class_alias(Job::class, 'Google_Service_Dataflow_Job');
