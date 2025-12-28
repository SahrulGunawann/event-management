<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1ListJobsResponse extends \Google\Collection
{
  protected $collection_key = 'jobs';
  protected $jobsType = GoogleCloudDatapipelinesV1Job::class;
  protected $jobsDataType = 'array';
  
  public $nextPageToken;

  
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


class_alias(GoogleCloudDatapipelinesV1ListJobsResponse::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1ListJobsResponse');
