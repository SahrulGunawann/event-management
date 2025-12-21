<?php


namespace Google\Service\AndroidEnterprise;

class MaintenanceWindow extends \Google\Model
{
  
  public $durationMs;
  
  public $startTimeAfterMidnightMs;

  
  public function setDurationMs($durationMs)
  {
    $this->durationMs = $durationMs;
  }
  
  public function getDurationMs()
  {
    return $this->durationMs;
  }
  
  public function setStartTimeAfterMidnightMs($startTimeAfterMidnightMs)
  {
    $this->startTimeAfterMidnightMs = $startTimeAfterMidnightMs;
  }
  
  public function getStartTimeAfterMidnightMs()
  {
    return $this->startTimeAfterMidnightMs;
  }
}


class_alias(MaintenanceWindow::class, 'Google_Service_AndroidEnterprise_MaintenanceWindow');
