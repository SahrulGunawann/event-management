<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ExecutionStatus extends \Google\Model
{
  
  public const CURRENT_EXECUTION_STATE_CURRENT_EXECUTION_STATE_UNSPECIFIED = 'CURRENT_EXECUTION_STATE_UNSPECIFIED';
  
  public const CURRENT_EXECUTION_STATE_RUNNING = 'RUNNING';
  
  public const CURRENT_EXECUTION_STATE_NOT_RUNNING = 'NOT_RUNNING';
  
  public $currentExecutionState;
  protected $lastExecutionType = GoogleCloudApihubV1LastExecution::class;
  protected $lastExecutionDataType = '';

  
  public function setCurrentExecutionState($currentExecutionState)
  {
    $this->currentExecutionState = $currentExecutionState;
  }
  
  public function getCurrentExecutionState()
  {
    return $this->currentExecutionState;
  }
  
  public function setLastExecution(GoogleCloudApihubV1LastExecution $lastExecution)
  {
    $this->lastExecution = $lastExecution;
  }
  
  public function getLastExecution()
  {
    return $this->lastExecution;
  }
}


class_alias(GoogleCloudApihubV1ExecutionStatus::class, 'Google_Service_APIhub_GoogleCloudApihubV1ExecutionStatus');
