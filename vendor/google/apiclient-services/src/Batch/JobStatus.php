<?php


namespace Google\Service\Batch;

class JobStatus extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_QUEUED = 'QUEUED';
  
  public const STATE_SCHEDULED = 'SCHEDULED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DELETION_IN_PROGRESS = 'DELETION_IN_PROGRESS';
  
  public const STATE_CANCELLATION_IN_PROGRESS = 'CANCELLATION_IN_PROGRESS';
  
  public const STATE_CANCELLED = 'CANCELLED';
  protected $collection_key = 'statusEvents';
  
  public $runDuration;
  
  public $state;
  protected $statusEventsType = StatusEvent::class;
  protected $statusEventsDataType = 'array';
  protected $taskGroupsType = TaskGroupStatus::class;
  protected $taskGroupsDataType = 'map';

  
  public function setRunDuration($runDuration)
  {
    $this->runDuration = $runDuration;
  }
  
  public function getRunDuration()
  {
    return $this->runDuration;
  }
  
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
  
  public function setTaskGroups($taskGroups)
  {
    $this->taskGroups = $taskGroups;
  }
  
  public function getTaskGroups()
  {
    return $this->taskGroups;
  }
}


class_alias(JobStatus::class, 'Google_Service_Batch_JobStatus');
