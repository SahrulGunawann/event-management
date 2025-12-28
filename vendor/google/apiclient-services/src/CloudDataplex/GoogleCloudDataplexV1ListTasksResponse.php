<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListTasksResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  
  public $nextPageToken;
  protected $tasksType = GoogleCloudDataplexV1Task::class;
  protected $tasksDataType = 'array';
  
  public $unreachableLocations;

  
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
  
  public function setUnreachableLocations($unreachableLocations)
  {
    $this->unreachableLocations = $unreachableLocations;
  }
  
  public function getUnreachableLocations()
  {
    return $this->unreachableLocations;
  }
}


class_alias(GoogleCloudDataplexV1ListTasksResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListTasksResponse');
