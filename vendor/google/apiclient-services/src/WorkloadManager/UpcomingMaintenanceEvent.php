<?php


namespace Google\Service\WorkloadManager;

class UpcomingMaintenanceEvent extends \Google\Model
{
  
  public $endTime;
  
  public $maintenanceStatus;
  
  public $onHostMaintenance;
  
  public $startTime;
  
  public $type;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setMaintenanceStatus($maintenanceStatus)
  {
    $this->maintenanceStatus = $maintenanceStatus;
  }
  
  public function getMaintenanceStatus()
  {
    return $this->maintenanceStatus;
  }
  
  public function setOnHostMaintenance($onHostMaintenance)
  {
    $this->onHostMaintenance = $onHostMaintenance;
  }
  
  public function getOnHostMaintenance()
  {
    return $this->onHostMaintenance;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(UpcomingMaintenanceEvent::class, 'Google_Service_WorkloadManager_UpcomingMaintenanceEvent');
