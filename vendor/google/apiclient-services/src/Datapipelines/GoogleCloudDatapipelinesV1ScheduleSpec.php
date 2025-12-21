<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1ScheduleSpec extends \Google\Model
{
  
  public $nextJobTime;
  
  public $schedule;
  
  public $timeZone;

  
  public function setNextJobTime($nextJobTime)
  {
    $this->nextJobTime = $nextJobTime;
  }
  
  public function getNextJobTime()
  {
    return $this->nextJobTime;
  }
  
  public function setSchedule($schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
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


class_alias(GoogleCloudDatapipelinesV1ScheduleSpec::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1ScheduleSpec');
