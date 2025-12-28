<?php


namespace Google\Service\Dataproc;

class SearchSessionSparkApplicationStageAttemptTasksResponse extends \Google\Collection
{
  protected $collection_key = 'sparkApplicationStageAttemptTasks';
  
  public $nextPageToken;
  protected $sparkApplicationStageAttemptTasksType = TaskData::class;
  protected $sparkApplicationStageAttemptTasksDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSparkApplicationStageAttemptTasks($sparkApplicationStageAttemptTasks)
  {
    $this->sparkApplicationStageAttemptTasks = $sparkApplicationStageAttemptTasks;
  }
  
  public function getSparkApplicationStageAttemptTasks()
  {
    return $this->sparkApplicationStageAttemptTasks;
  }
}


class_alias(SearchSessionSparkApplicationStageAttemptTasksResponse::class, 'Google_Service_Dataproc_SearchSessionSparkApplicationStageAttemptTasksResponse');
