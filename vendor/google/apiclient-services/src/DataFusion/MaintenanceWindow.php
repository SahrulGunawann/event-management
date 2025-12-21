<?php


namespace Google\Service\DataFusion;

class MaintenanceWindow extends \Google\Model
{
  protected $recurringTimeWindowType = RecurringTimeWindow::class;
  protected $recurringTimeWindowDataType = '';

  
  public function setRecurringTimeWindow(RecurringTimeWindow $recurringTimeWindow)
  {
    $this->recurringTimeWindow = $recurringTimeWindow;
  }
  
  public function getRecurringTimeWindow()
  {
    return $this->recurringTimeWindow;
  }
}


class_alias(MaintenanceWindow::class, 'Google_Service_DataFusion_MaintenanceWindow');
