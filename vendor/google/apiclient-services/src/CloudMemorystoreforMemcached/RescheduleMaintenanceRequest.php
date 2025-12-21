<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class RescheduleMaintenanceRequest extends \Google\Model
{
  
  public const RESCHEDULE_TYPE_RESCHEDULE_TYPE_UNSPECIFIED = 'RESCHEDULE_TYPE_UNSPECIFIED';
  
  public const RESCHEDULE_TYPE_IMMEDIATE = 'IMMEDIATE';
  
  public const RESCHEDULE_TYPE_NEXT_AVAILABLE_WINDOW = 'NEXT_AVAILABLE_WINDOW';
  
  public const RESCHEDULE_TYPE_SPECIFIC_TIME = 'SPECIFIC_TIME';
  
  public $rescheduleType;
  
  public $scheduleTime;

  
  public function setRescheduleType($rescheduleType)
  {
    $this->rescheduleType = $rescheduleType;
  }
  
  public function getRescheduleType()
  {
    return $this->rescheduleType;
  }
  
  public function setScheduleTime($scheduleTime)
  {
    $this->scheduleTime = $scheduleTime;
  }
  
  public function getScheduleTime()
  {
    return $this->scheduleTime;
  }
}


class_alias(RescheduleMaintenanceRequest::class, 'Google_Service_CloudMemorystoreforMemcached_RescheduleMaintenanceRequest');
