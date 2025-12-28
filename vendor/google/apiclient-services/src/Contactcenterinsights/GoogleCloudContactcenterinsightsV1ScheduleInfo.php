<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ScheduleInfo extends \Google\Model
{
  
  public $endTime;
  
  public $schedule;
  
  public $startTime;
  
  public $timeZone;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setSchedule($schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1ScheduleInfo::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ScheduleInfo');
