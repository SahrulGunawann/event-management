<?php


namespace Google\Service\WorkspaceEvents;

class StreamResponse extends \Google\Model
{
  protected $artifactUpdateType = TaskArtifactUpdateEvent::class;
  protected $artifactUpdateDataType = '';
  protected $messageType = Message::class;
  protected $messageDataType = '';
  protected $statusUpdateType = TaskStatusUpdateEvent::class;
  protected $statusUpdateDataType = '';
  protected $taskType = Task::class;
  protected $taskDataType = '';

  
  public function setArtifactUpdate(TaskArtifactUpdateEvent $artifactUpdate)
  {
    $this->artifactUpdate = $artifactUpdate;
  }
  
  public function getArtifactUpdate()
  {
    return $this->artifactUpdate;
  }
  
  public function setMessage(Message $message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setStatusUpdate(TaskStatusUpdateEvent $statusUpdate)
  {
    $this->statusUpdate = $statusUpdate;
  }
  
  public function getStatusUpdate()
  {
    return $this->statusUpdate;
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


class_alias(StreamResponse::class, 'Google_Service_WorkspaceEvents_StreamResponse');
