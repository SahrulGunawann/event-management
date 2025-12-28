<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1RunTaskResponse extends \Google\Model
{
  protected $jobType = GoogleCloudDataplexV1Job::class;
  protected $jobDataType = '';

  
  public function setJob(GoogleCloudDataplexV1Job $job)
  {
    $this->job = $job;
  }
  
  public function getJob()
  {
    return $this->job;
  }
}


class_alias(GoogleCloudDataplexV1RunTaskResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1RunTaskResponse');
