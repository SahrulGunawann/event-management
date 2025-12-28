<?php


namespace Google\Service\WorkspaceEvents;

class TaskStatusUpdateEvent extends \Google\Model
{
  
  public $contextId;
  
  public $final;
  
  public $metadata;
  protected $statusType = TaskStatus::class;
  protected $statusDataType = '';
  
  public $taskId;

  
  public function setContextId($contextId)
  {
    $this->contextId = $contextId;
  }
  
  public function getContextId()
  {
    return $this->contextId;
  }
  
  public function setFinal($final)
  {
    $this->final = $final;
  }
  
  public function getFinal()
  {
    return $this->final;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setStatus(TaskStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTaskId($taskId)
  {
    $this->taskId = $taskId;
  }
  
  public function getTaskId()
  {
    return $this->taskId;
  }
}


class_alias(TaskStatusUpdateEvent::class, 'Google_Service_WorkspaceEvents_TaskStatusUpdateEvent');
