<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class MaintenanceSchedule extends \Google\Model
{
  
  public $endTime;
  
  public $scheduleDeadlineTime;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setScheduleDeadlineTime($scheduleDeadlineTime)
  {
    $this->scheduleDeadlineTime = $scheduleDeadlineTime;
  }
  
  public function getScheduleDeadlineTime()
  {
    return $this->scheduleDeadlineTime;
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


class_alias(MaintenanceSchedule::class, 'Google_Service_CloudMemorystoreforMemcached_MaintenanceSchedule');
