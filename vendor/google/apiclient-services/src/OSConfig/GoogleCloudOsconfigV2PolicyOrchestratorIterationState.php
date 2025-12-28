<?php


namespace Google\Service\OSConfig;

class GoogleCloudOsconfigV2PolicyOrchestratorIterationState extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROCESSING = 'PROCESSING';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_UNKNOWN = 'UNKNOWN';
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $failedActions;
  
  public $finishTime;
  
  public $iterationId;
  
  public $performedActions;
  
  public $progress;
  
  public $startTime;
  
  public $state;

  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setFailedActions($failedActions)
  {
    $this->failedActions = $failedActions;
  }
  
  public function getFailedActions()
  {
    return $this->failedActions;
  }
  
  public function setFinishTime($finishTime)
  {
    $this->finishTime = $finishTime;
  }
  
  public function getFinishTime()
  {
    return $this->finishTime;
  }
  
  public function setIterationId($iterationId)
  {
    $this->iterationId = $iterationId;
  }
  
  public function getIterationId()
  {
    return $this->iterationId;
  }
  
  public function setPerformedActions($performedActions)
  {
    $this->performedActions = $performedActions;
  }
  
  public function getPerformedActions()
  {
    return $this->performedActions;
  }
  
  public function setProgress($progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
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
}


class_alias(GoogleCloudOsconfigV2PolicyOrchestratorIterationState::class, 'Google_Service_OSConfig_GoogleCloudOsconfigV2PolicyOrchestratorIterationState');
