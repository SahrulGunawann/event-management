<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PipelineTaskDetailPipelineTaskStatus extends \Google\Model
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
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  
  public $state;
  
  public $updateTime;

  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(GoogleCloudAiplatformV1PipelineTaskDetailPipelineTaskStatus::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PipelineTaskDetailPipelineTaskStatus');
