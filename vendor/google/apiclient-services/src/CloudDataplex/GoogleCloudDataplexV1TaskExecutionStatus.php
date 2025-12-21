<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1TaskExecutionStatus extends \Google\Model
{
  protected $latestJobType = GoogleCloudDataplexV1Job::class;
  protected $latestJobDataType = '';
  
  public $updateTime;

  
  public function setLatestJob(GoogleCloudDataplexV1Job $latestJob)
  {
    $this->latestJob = $latestJob;
  }
  
  public function getLatestJob()
  {
    return $this->latestJob;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudDataplexV1TaskExecutionStatus::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1TaskExecutionStatus');
