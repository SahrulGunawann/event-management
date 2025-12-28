<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StorageDatabasecenterPartnerapiV1mainResourceMaintenanceSchedule extends \Google\Model
{
  
  public const DAY_DAY_OF_WEEK_UNSPECIFIED = 'DAY_OF_WEEK_UNSPECIFIED';
  
  public const DAY_MONDAY = 'MONDAY';
  
  public const DAY_TUESDAY = 'TUESDAY';
  
  public const DAY_WEDNESDAY = 'WEDNESDAY';
  
  public const DAY_THURSDAY = 'THURSDAY';
  
  public const DAY_FRIDAY = 'FRIDAY';
  
  public const DAY_SATURDAY = 'SATURDAY';
  
  public const DAY_SUNDAY = 'SUNDAY';
  
  public const PHASE_PHASE_UNSPECIFIED = 'PHASE_UNSPECIFIED';
  
  public const PHASE_ANY = 'ANY';
  
  public const PHASE_WEEK1 = 'WEEK1';
  
  public const PHASE_WEEK2 = 'WEEK2';
  
  public const PHASE_WEEK5 = 'WEEK5';
  
  public $day;
  
  public $phase;
  protected $timeType = GoogleTypeTimeOfDay::class;
  protected $timeDataType = '';

  
  public function setDay($day)
  {
    $this->day = $day;
  }
  
  public function getDay()
  {
    return $this->day;
  }
  
  public function setPhase($phase)
  {
    $this->phase = $phase;
  }
  
  public function getPhase()
  {
    return $this->phase;
  }
  
  public function setTime(GoogleTypeTimeOfDay $time)
  {
    $this->time = $time;
  }
  
  public function getTime()
  {
    return $this->time;
  }
}


class_alias(StorageDatabasecenterPartnerapiV1mainResourceMaintenanceSchedule::class, 'Google_Service_CloudAlloyDBAdmin_StorageDatabasecenterPartnerapiV1mainResourceMaintenanceSchedule');
