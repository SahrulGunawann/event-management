<?php


namespace Google\Service\StorageBatchOperations;

class ListJobsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $jobsType = Job::class;
  protected $jobsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setJobs($jobs)
  {
    $this->jobs = $jobs;
  }
  
  public function getJobs()
  {
    return $this->jobs;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(ListJobsResponse::class, 'Google_Service_StorageBatchOperations_ListJobsResponse');
