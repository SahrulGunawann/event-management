<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ScheduledMaintenance extends \Google\Model
{
  
  public $startTime;

  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleCloudApigeeV1ScheduledMaintenance::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ScheduledMaintenance');
