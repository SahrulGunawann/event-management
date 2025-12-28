<?php


namespace Google\Service\Dataform;

class ScheduledExecutionRecord extends \Google\Model
{
  protected $errorStatusType = Status::class;
  protected $errorStatusDataType = '';
  
  public $executionTime;
  
  public $workflowInvocation;

  
  public function setErrorStatus(Status $errorStatus)
  {
    $this->errorStatus = $errorStatus;
  }
  
  public function getErrorStatus()
  {
    return $this->errorStatus;
  }
  
  public function setExecutionTime($executionTime)
  {
    $this->executionTime = $executionTime;
  }
  
  public function getExecutionTime()
  {
    return $this->executionTime;
  }
  
  public function setWorkflowInvocation($workflowInvocation)
  {
    $this->workflowInvocation = $workflowInvocation;
  }
  
  public function getWorkflowInvocation()
  {
    return $this->workflowInvocation;
  }
}


class_alias(ScheduledExecutionRecord::class, 'Google_Service_Dataform_ScheduledExecutionRecord');
