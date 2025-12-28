<?php


namespace Google\Service\Dataflow;

class ListJobsResponse extends \Google\Collection
{
  protected $collection_key = 'jobs';
  protected $failedLocationType = FailedLocation::class;
  protected $failedLocationDataType = 'array';
  protected $jobsType = Job::class;
  protected $jobsDataType = 'array';
  
  public $nextPageToken;

  
  public function setFailedLocation($failedLocation)
  {
    $this->failedLocation = $failedLocation;
  }
  
  public function getFailedLocation()
  {
    return $this->failedLocation;
  }
  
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
}


class_alias(ListJobsResponse::class, 'Google_Service_Dataflow_ListJobsResponse');
