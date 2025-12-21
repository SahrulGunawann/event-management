<?php


namespace Google\Service\Dataflow;

class StageExecutionDetails extends \Google\Collection
{
  protected $collection_key = 'workers';
  
  public $nextPageToken;
  protected $workersType = WorkerDetails::class;
  protected $workersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setWorkers($workers)
  {
    $this->workers = $workers;
  }
  
  public function getWorkers()
  {
    return $this->workers;
  }
}


class_alias(StageExecutionDetails::class, 'Google_Service_Dataflow_StageExecutionDetails');
