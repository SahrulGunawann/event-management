<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class MaintenanceWindow extends \Google\Model
{
  protected $dailyCycleType = DailyCycle::class;
  protected $dailyCycleDataType = '';
  protected $weeklyCycleType = WeeklyCycle::class;
  protected $weeklyCycleDataType = '';

  
  public function setDailyCycle(DailyCycle $dailyCycle)
  {
    $this->dailyCycle = $dailyCycle;
  }
  
  public function getDailyCycle()
  {
    return $this->dailyCycle;
  }
  
  public function setWeeklyCycle(WeeklyCycle $weeklyCycle)
  {
    $this->weeklyCycle = $weeklyCycle;
  }
  
  public function getWeeklyCycle()
  {
    return $this->weeklyCycle;
  }
}


class_alias(MaintenanceWindow::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_MaintenanceWindow');
