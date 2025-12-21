<?php


namespace Google\Service\Batch;

class ListTasksResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $tasksType = Task::class;
  protected $tasksDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTasks($tasks)
  {
    $this->tasks = $tasks;
  }
  
  public function getTasks()
  {
    return $this->tasks;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListTasksResponse::class, 'Google_Service_Batch_ListTasksResponse');
