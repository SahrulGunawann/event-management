<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ConditionTimeRange extends \Google\Model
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


class_alias(GoogleCloudRetailV2ConditionTimeRange::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ConditionTimeRange');
