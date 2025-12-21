<?php


namespace Google\Service\CloudTasks;

class ListTasksResponse extends \Google\Collection
{
  protected $collection_key = 'tasks';
  
  public $nextPageToken;
  protected $tasksType = Task::class;
  protected $tasksDataType = 'array';

  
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
}


class_alias(ListTasksResponse::class, 'Google_Service_CloudTasks_ListTasksResponse');
