<?php


namespace Google\Service\Batch;

class TaskStatus extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_ASSIGNED = 'ASSIGNED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_UNEXECUTED = 'UNEXECUTED';
  protected $collection_key = 'statusEvents';
  
  public $state;
  protected $statusEventsType = StatusEvent::class;
  protected $statusEventsDataType = 'array';

  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStatusEvents($statusEvents)
  {
    $this->statusEvents = $statusEvents;
  }
  
  public function getStatusEvents()
  {
    return $this->statusEvents;
  }
}


class_alias(TaskStatus::class, 'Google_Service_Batch_TaskStatus');
