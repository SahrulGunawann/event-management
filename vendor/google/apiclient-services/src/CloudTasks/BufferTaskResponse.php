<?php


namespace Google\Service\CloudTasks;

class BufferTaskResponse extends \Google\Model
{
  protected $taskType = Task::class;
  protected $taskDataType = '';

  
  public function setTask(Task $task)
  {
    $this->task = $task;
  }
  
  public function getTask()
  {
    return $this->task;
  }
}


class_alias(BufferTaskResponse::class, 'Google_Service_CloudTasks_BufferTaskResponse');
