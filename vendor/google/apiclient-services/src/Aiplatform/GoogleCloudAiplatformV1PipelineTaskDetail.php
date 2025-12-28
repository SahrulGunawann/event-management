<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PipelineTaskDetail extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_CANCEL_PENDING = 'CANCEL_PENDING';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_SKIPPED = 'SKIPPED';
  
  public const STATE_NOT_TRIGGERED = 'NOT_TRIGGERED';
  protected $collection_key = 'pipelineTaskStatus';
  
  public $createTime;
  
  public $endTime;
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  protected $executionType = GoogleCloudAiplatformV1Execution::class;
  protected $executionDataType = '';
  protected $executorDetailType = GoogleCloudAiplatformV1PipelineTaskExecutorDetail::class;
  protected $executorDetailDataType = '';
  protected $inputsType = GoogleCloudAiplatformV1PipelineTaskDetailArtifactList::class;
  protected $inputsDataType = 'map';
  protected $outputsType = GoogleCloudAiplatformV1PipelineTaskDetailArtifactList::class;
  protected $outputsDataType = 'map';
  
  public $parentTaskId;
  protected $pipelineTaskStatusType = GoogleCloudAiplatformV1PipelineTaskDetailPipelineTaskStatus::class;
  protected $pipelineTaskStatusDataType = 'array';
  
  public $startTime;
  
  public $state;
  
  public $taskId;
  
  public $taskName;
  
  public $taskUniqueName;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setExecution(GoogleCloudAiplatformV1Execution $execution)
  {
    $this->execution = $execution;
  }
  
  public function getExecution()
  {
    return $this->execution;
  }
  
  public function setExecutorDetail(GoogleCloudAiplatformV1PipelineTaskExecutorDetail $executorDetail)
  {
    $this->executorDetail = $executorDetail;
  }
  
  public function getExecutorDetail()
  {
    return $this->executorDetail;
  }
  
  public function setInputs($inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
  
  public function setOutputs($outputs)
  {
    $this->outputs = $outputs;
  }
  
  public function getOutputs()
  {
    return $this->outputs;
  }
  
  public function setParentTaskId($parentTaskId)
  {
    $this->parentTaskId = $parentTaskId;
  }
  
  public function getParentTaskId()
  {
    return $this->parentTaskId;
  }
  
  public function setPipelineTaskStatus($pipelineTaskStatus)
  {
    $this->pipelineTaskStatus = $pipelineTaskStatus;
  }
  
  public function getPipelineTaskStatus()
  {
    return $this->pipelineTaskStatus;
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
  
  public function setTaskId($taskId)
  {
    $this->taskId = $taskId;
  }
  
  public function getTaskId()
  {
    return $this->taskId;
  }
  
  public function setTaskName($taskName)
  {
    $this->taskName = $taskName;
  }
  
  public function getTaskName()
  {
    return $this->taskName;
  }
  
  public function setTaskUniqueName($taskUniqueName)
  {
    $this->taskUniqueName = $taskUniqueName;
  }
  
  public function getTaskUniqueName()
  {
    return $this->taskUniqueName;
  }
}


class_alias(GoogleCloudAiplatformV1PipelineTaskDetail::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PipelineTaskDetail');
