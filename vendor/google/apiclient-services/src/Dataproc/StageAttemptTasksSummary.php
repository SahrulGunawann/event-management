<?php


namespace Google\Service\Dataproc;

class StageAttemptTasksSummary extends \Google\Model
{
  
  public $applicationId;
  
  public $numFailedTasks;
  
  public $numKilledTasks;
  
  public $numPendingTasks;
  
  public $numRunningTasks;
  
  public $numSuccessTasks;
  
  public $numTasks;
  
  public $stageAttemptId;
  
  public $stageId;

  
  public function setApplicationId($applicationId)
  {
    $this->applicationId = $applicationId;
  }
  
  public function getApplicationId()
  {
    return $this->applicationId;
  }
  
  public function setNumFailedTasks($numFailedTasks)
  {
    $this->numFailedTasks = $numFailedTasks;
  }
  
  public function getNumFailedTasks()
  {
    return $this->numFailedTasks;
  }
  
  public function setNumKilledTasks($numKilledTasks)
  {
    $this->numKilledTasks = $numKilledTasks;
  }
  
  public function getNumKilledTasks()
  {
    return $this->numKilledTasks;
  }
  
  public function setNumPendingTasks($numPendingTasks)
  {
    $this->numPendingTasks = $numPendingTasks;
  }
  
  public function getNumPendingTasks()
  {
    return $this->numPendingTasks;
  }
  
  public function setNumRunningTasks($numRunningTasks)
  {
    $this->numRunningTasks = $numRunningTasks;
  }
  
  public function getNumRunningTasks()
  {
    return $this->numRunningTasks;
  }
  
  public function setNumSuccessTasks($numSuccessTasks)
  {
    $this->numSuccessTasks = $numSuccessTasks;
  }
  
  public function getNumSuccessTasks()
  {
    return $this->numSuccessTasks;
  }
  
  public function setNumTasks($numTasks)
  {
    $this->numTasks = $numTasks;
  }
  
  public function getNumTasks()
  {
    return $this->numTasks;
  }
  
  public function setStageAttemptId($stageAttemptId)
  {
    $this->stageAttemptId = $stageAttemptId;
  }
  
  public function getStageAttemptId()
  {
    return $this->stageAttemptId;
  }
  
  public function setStageId($stageId)
  {
    $this->stageId = $stageId;
  }
  
  public function getStageId()
  {
    return $this->stageId;
  }
}


class_alias(StageAttemptTasksSummary::class, 'Google_Service_Dataproc_StageAttemptTasksSummary');
