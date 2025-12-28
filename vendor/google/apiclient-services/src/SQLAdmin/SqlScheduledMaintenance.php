<?php


namespace Google\Service\SQLAdmin;

class SqlScheduledMaintenance extends \Google\Model
{
  
  public $canDefer;
  
  public $canReschedule;
  
  public $scheduleDeadlineTime;
  
  public $startTime;

  
  public function setCanDefer($canDefer)
  {
    $this->canDefer = $canDefer;
  }
  
  public function getCanDefer()
  {
    return $this->canDefer;
  }
  
  public function setCanReschedule($canReschedule)
  {
    $this->canReschedule = $canReschedule;
  }
  
  public function getCanReschedule()
  {
    return $this->canReschedule;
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


class_alias(SqlScheduledMaintenance::class, 'Google_Service_SQLAdmin_SqlScheduledMaintenance');
