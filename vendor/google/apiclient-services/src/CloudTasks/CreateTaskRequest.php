<?php


namespace Google\Service\CloudTasks;

class CreateTaskRequest extends \Google\Model
{
  
  public const RESPONSE_VIEW_VIEW_UNSPECIFIED = 'VIEW_UNSPECIFIED';
  
  public const RESPONSE_VIEW_BASIC = 'BASIC';
  
  public const RESPONSE_VIEW_FULL = 'FULL';
  
  public $responseView;
  protected $taskType = Task::class;
  protected $taskDataType = '';

  
  public function setResponseView($responseView)
  {
    $this->responseView = $responseView;
  }
  
  public function getResponseView()
  {
    return $this->responseView;
  }
  
  public function setTask(Task $task)
  {
    $this->task = $task;
  }
  
  public function getTask()
  {
    return $this->task;
  }
}


class_alias(CreateTaskRequest::class, 'Google_Service_CloudTasks_CreateTaskRequest');
