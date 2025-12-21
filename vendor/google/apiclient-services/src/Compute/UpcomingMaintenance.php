<?php


namespace Google\Service\Compute;

class UpcomingMaintenance extends \Google\Collection
{
  
  public const MAINTENANCE_STATUS_ONGOING = 'ONGOING';
  
  public const MAINTENANCE_STATUS_PENDING = 'PENDING';
  
  public const MAINTENANCE_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_MULTIPLE = 'MULTIPLE';
  
  public const TYPE_SCHEDULED = 'SCHEDULED';
  
  public const TYPE_UNKNOWN_TYPE = 'UNKNOWN_TYPE';
  
  public const TYPE_UNSCHEDULED = 'UNSCHEDULED';
  protected $collection_key = 'maintenanceReasons';
  
  public $canReschedule;
  
  public $latestWindowStartTime;
  
  public $maintenanceOnShutdown;
  
  public $maintenanceReasons;
  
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
  
  public function setMaintenanceOnShutdown($maintenanceOnShutdown)
  {
    $this->maintenanceOnShutdown = $maintenanceOnShutdown;
  }
  
  public function getMaintenanceOnShutdown()
  {
    return $this->maintenanceOnShutdown;
  }
  
  public function setMaintenanceReasons($maintenanceReasons)
  {
    $this->maintenanceReasons = $maintenanceReasons;
  }
  
  public function getMaintenanceReasons()
  {
    return $this->maintenanceReasons;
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


class_alias(UpcomingMaintenance::class, 'Google_Service_Compute_UpcomingMaintenance');
