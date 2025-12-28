<?php


namespace Google\Service\Dataproc;

class SpeculationStageSummary extends \Google\Model
{
  
  public $numActiveTasks;
  
  public $numCompletedTasks;
  
  public $numFailedTasks;
  
  public $numKilledTasks;
  
  public $numTasks;
  
  public $stageAttemptId;
  
  public $stageId;

  
  public function setNumActiveTasks($numActiveTasks)
  {
    $this->numActiveTasks = $numActiveTasks;
  }
  
  public function getNumActiveTasks()
  {
    return $this->numActiveTasks;
  }
  
  public function setNumCompletedTasks($numCompletedTasks)
  {
    $this->numCompletedTasks = $numCompletedTasks;
  }
  
  public function getNumCompletedTasks()
  {
    return $this->numCompletedTasks;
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


class_alias(SpeculationStageSummary::class, 'Google_Service_Dataproc_SpeculationStageSummary');
