<?php


namespace Google\Service\CloudRedis;

class ResourceMaintenanceInfo extends \Google\Collection
{
  protected $collection_key = 'denyMaintenanceSchedules';
  protected $denyMaintenanceSchedulesType = ResourceMaintenanceDenySchedule::class;
  protected $denyMaintenanceSchedulesDataType = 'array';
  protected $maintenanceScheduleType = ResourceMaintenanceSchedule::class;
  protected $maintenanceScheduleDataType = '';
  
  public $maintenanceVersion;

  
  public function setDenyMaintenanceSchedules($denyMaintenanceSchedules)
  {
    $this->denyMaintenanceSchedules = $denyMaintenanceSchedules;
  }
  
  public function getDenyMaintenanceSchedules()
  {
    return $this->denyMaintenanceSchedules;
  }
  
  public function setMaintenanceSchedule(ResourceMaintenanceSchedule $maintenanceSchedule)
  {
    $this->maintenanceSchedule = $maintenanceSchedule;
  }
  
  public function getMaintenanceSchedule()
  {
    return $this->maintenanceSchedule;
  }
  
  public function setMaintenanceVersion($maintenanceVersion)
  {
    $this->maintenanceVersion = $maintenanceVersion;
  }
  
  public function getMaintenanceVersion()
  {
    return $this->maintenanceVersion;
  }
}


class_alias(ResourceMaintenanceInfo::class, 'Google_Service_CloudRedis_ResourceMaintenanceInfo');
