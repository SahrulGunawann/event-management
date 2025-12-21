<?php


namespace Google\Service\DataFusion;

class MaintenancePolicy extends \Google\Model
{
  protected $maintenanceExclusionWindowType = TimeWindow::class;
  protected $maintenanceExclusionWindowDataType = '';
  protected $maintenanceWindowType = MaintenanceWindow::class;
  protected $maintenanceWindowDataType = '';

  
  public function setMaintenanceExclusionWindow(TimeWindow $maintenanceExclusionWindow)
  {
    $this->maintenanceExclusionWindow = $maintenanceExclusionWindow;
  }
  
  public function getMaintenanceExclusionWindow()
  {
    return $this->maintenanceExclusionWindow;
  }
  
  public function setMaintenanceWindow(MaintenanceWindow $maintenanceWindow)
  {
    $this->maintenanceWindow = $maintenanceWindow;
  }
  
  public function getMaintenanceWindow()
  {
    return $this->maintenanceWindow;
  }
}


class_alias(MaintenancePolicy::class, 'Google_Service_DataFusion_MaintenancePolicy');
