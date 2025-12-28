<?php


namespace Google\Service\Dataproc;

class WorkflowNode extends \Google\Collection
{
  
  public const STATE_NODE_STATE_UNSPECIFIED = 'NODE_STATE_UNSPECIFIED';
  
  public const STATE_BLOCKED = 'BLOCKED';
  
  public const STATE_RUNNABLE = 'RUNNABLE';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'prerequisiteStepIds';
  
  public $error;
  
  public $jobId;
  
  public $prerequisiteStepIds;
  
  public $state;
  
  public $stepId;

  
  public function setError($error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
  
  public function setPrerequisiteStepIds($prerequisiteStepIds)
  {
    $this->prerequisiteStepIds = $prerequisiteStepIds;
  }
  
  public function getPrerequisiteStepIds()
  {
    return $this->prerequisiteStepIds;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStepId($stepId)
  {
    $this->stepId = $stepId;
  }
  
  public function getStepId()
  {
    return $this->stepId;
  }
}


class_alias(WorkflowNode::class, 'Google_Service_Dataproc_WorkflowNode');
