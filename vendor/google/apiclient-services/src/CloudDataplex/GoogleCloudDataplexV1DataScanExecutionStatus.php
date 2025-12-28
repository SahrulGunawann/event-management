<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataScanExecutionStatus extends \Google\Model
{
  
  public $latestJobCreateTime;
  
  public $latestJobEndTime;
  
  public $latestJobStartTime;

  
  public function setLatestJobCreateTime($latestJobCreateTime)
  {
    $this->latestJobCreateTime = $latestJobCreateTime;
  }
  
  public function getLatestJobCreateTime()
  {
    return $this->latestJobCreateTime;
  }
  
  public function setLatestJobEndTime($latestJobEndTime)
  {
    $this->latestJobEndTime = $latestJobEndTime;
  }
  
  public function getLatestJobEndTime()
  {
    return $this->latestJobEndTime;
  }
  
  public function setLatestJobStartTime($latestJobStartTime)
  {
    $this->latestJobStartTime = $latestJobStartTime;
  }
  
  public function getLatestJobStartTime()
  {
    return $this->latestJobStartTime;
  }
}


class_alias(GoogleCloudDataplexV1DataScanExecutionStatus::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataScanExecutionStatus');
