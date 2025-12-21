<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaConditionTimeRange extends \Google\Model
{
  
  public $endTime;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaConditionTimeRange::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaConditionTimeRange');
