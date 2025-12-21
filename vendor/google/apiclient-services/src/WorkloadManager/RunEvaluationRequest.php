<?php


namespace Google\Service\WorkloadManager;

class RunEvaluationRequest extends \Google\Model
{
  protected $executionType = Execution::class;
  protected $executionDataType = '';
  
  public $executionId;
  
  public $requestId;

  
  public function setExecution(Execution $execution)
  {
    $this->execution = $execution;
  }
  
  public function getExecution()
  {
    return $this->execution;
  }
  
  public function setExecutionId($executionId)
  {
    $this->executionId = $executionId;
  }
  
  public function getExecutionId()
  {
    return $this->executionId;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(RunEvaluationRequest::class, 'Google_Service_WorkloadManager_RunEvaluationRequest');
