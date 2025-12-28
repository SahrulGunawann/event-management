<?php


namespace Google\Service\Container;

class DailyMaintenanceWindow extends \Google\Model
{
  
  public $duration;
  
  public $startTime;

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(DailyMaintenanceWindow::class, 'Google_Service_Container_DailyMaintenanceWindow');
