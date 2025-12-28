<?php


namespace Google\Service\TPU;

class UpcomingMaintenance extends \Google\Model
{
  
  public const MAINTENANCE_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const MAINTENANCE_STATUS_PENDING = 'PENDING';
  
  public const MAINTENANCE_STATUS_ONGOING = 'ONGOING';
  
  public const TYPE_UNKNOWN_TYPE = 'UNKNOWN_TYPE';
  
  public const TYPE_SCHEDULED = 'SCHEDULED';
  
  public const TYPE_UNSCHEDULED = 'UNSCHEDULED';
  
  public $canReschedule;
  
  public $latestWindowStartTime;
  
  public $maintenanceStatus;
  
  public $type;
  
  public $windowEndTime;
  
  public $windowStartTime;

  
  public function setCanReschedule($canReschedule)
  {
    $this->canReschedule = $canReschedule;
  }
  
  public function getCanReschedule()
  {
    return $this->canReschedule;
  }
  
  public function setLatestWindowStartTime($latestWindowStartTime)
  {
    $this->latestWindowStartTime = $latestWindowStartTime;
  }
  
  public function getLatestWindowStartTime()
  {
    return $this->latestWindowStartTime;
  }
  
  public function setMaintenanceStatus($maintenanceStatus)
  {
    $this->maintenanceStatus = $maintenanceStatus;
  }
  
  public function getMaintenanceStatus()
  {
    return $this->maintenanceStatus;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setWindowEndTime($windowEndTime)
  {
    $this->windowEndTime = $windowEndTime;
  }
  
  public function getWindowEndTime()
  {
    return $this->windowEndTime;
  }
  
  public function setWindowStartTime($windowStartTime)
  {
    $this->windowStartTime = $windowStartTime;
  }
  
  public function getWindowStartTime()
  {
    return $this->windowStartTime;
  }
}


class_alias(UpcomingMaintenance::class, 'Google_Service_TPU_UpcomingMaintenance');
