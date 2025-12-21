<?php


namespace Google\Service\YouTubeReporting;

class ListJobsResponse extends \Google\Collection
{
  protected $collection_key = 'jobs';
  protected $jobsType = Job::class;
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


class_alias(ListJobsResponse::class, 'Google_Service_YouTubeReporting_ListJobsResponse');
