<?php


namespace Google\Service\CloudAlloyDBAdmin;

class MaintenanceUpdatePolicy extends \Google\Collection
{
  protected $collection_key = 'maintenanceWindows';
  protected $denyMaintenancePeriodsType = DenyMaintenancePeriod::class;
  protected $denyMaintenancePeriodsDataType = 'array';
  protected $maintenanceWindowsType = MaintenanceWindow::class;
  protected $maintenanceWindowsDataType = 'array';

  
  public function setDenyMaintenancePeriods($denyMaintenancePeriods)
  {
    $this->denyMaintenancePeriods = $denyMaintenancePeriods;
  }
  
  public function getDenyMaintenancePeriods()
  {
    return $this->denyMaintenancePeriods;
  }
  
  public function setMaintenanceWindows($maintenanceWindows)
  {
    $this->maintenanceWindows = $maintenanceWindows;
  }
  
  public function getMaintenanceWindows()
  {
    return $this->maintenanceWindows;
  }
}


class_alias(MaintenanceUpdatePolicy::class, 'Google_Service_CloudAlloyDBAdmin_MaintenanceUpdatePolicy');
