<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1ListJobsResponse extends \Google\Collection
{
  protected $collection_key = 'jobs';
  protected $jobsType = GoogleCloudMlV1Job::class;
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


class_alias(GoogleCloudMlV1ListJobsResponse::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1ListJobsResponse');
