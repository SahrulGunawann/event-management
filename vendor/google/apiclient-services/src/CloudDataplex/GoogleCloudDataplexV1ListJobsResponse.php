<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListJobsResponse extends \Google\Collection
{
  protected $collection_key = 'jobs';
  protected $jobsType = GoogleCloudDataplexV1Job::class;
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


class_alias(GoogleCloudDataplexV1ListJobsResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListJobsResponse');
