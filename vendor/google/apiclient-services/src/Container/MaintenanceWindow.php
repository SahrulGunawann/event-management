<?php


namespace Google\Service\Container;

class MaintenanceWindow extends \Google\Model
{
  protected $dailyMaintenanceWindowType = DailyMaintenanceWindow::class;
  protected $dailyMaintenanceWindowDataType = '';
  protected $maintenanceExclusionsType = TimeWindow::class;
  protected $maintenanceExclusionsDataType = 'map';
  protected $recurringWindowType = RecurringTimeWindow::class;
  protected $recurringWindowDataType = '';

  
  public function setDailyMaintenanceWindow(DailyMaintenanceWindow $dailyMaintenanceWindow)
  {
    $this->dailyMaintenanceWindow = $dailyMaintenanceWindow;
  }
  
  public function getDailyMaintenanceWindow()
  {
    return $this->dailyMaintenanceWindow;
  }
  
  public function setMaintenanceExclusions($maintenanceExclusions)
  {
    $this->maintenanceExclusions = $maintenanceExclusions;
  }
  
  public function getMaintenanceExclusions()
  {
    return $this->maintenanceExclusions;
  }
  
  public function setRecurringWindow(RecurringTimeWindow $recurringWindow)
  {
    $this->recurringWindow = $recurringWindow;
  }
  
  public function getRecurringWindow()
  {
    return $this->recurringWindow;
  }
}


class_alias(MaintenanceWindow::class, 'Google_Service_Container_MaintenanceWindow');
