<?php


namespace Google\Service\Batch;

class AgentTaskInfo extends \Google\Model
{
  
  public $runnable;
  
  public $taskId;
  protected $taskStatusType = TaskStatus::class;
  protected $taskStatusDataType = '';

  
  public function setRunnable($runnable)
  {
    $this->runnable = $runnable;
  }
  
  public function getRunnable()
  {
    return $this->runnable;
  }
  
  public function setTaskId($taskId)
  {
    $this->taskId = $taskId;
  }
  
  public function getTaskId()
  {
    return $this->taskId;
  }
  
  public function setTaskStatus(TaskStatus $taskStatus)
  {
    $this->taskStatus = $taskStatus;
  }
  
  public function getTaskStatus()
  {
    return $this->taskStatus;
  }
}


class_alias(AgentTaskInfo::class, 'Google_Service_Batch_AgentTaskInfo');
