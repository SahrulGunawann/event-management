<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2ListTasksResponse extends \Google\Collection
{
  protected $collection_key = 'tasks';
  
  public $nextPageToken;
  protected $tasksType = GoogleCloudRunV2Task::class;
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


class_alias(GoogleCloudRunV2ListTasksResponse::class, 'Google_Service_CloudRun_GoogleCloudRunV2ListTasksResponse');
