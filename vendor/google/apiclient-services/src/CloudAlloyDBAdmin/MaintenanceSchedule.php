<?php


namespace Google\Service\CloudAlloyDBAdmin;

class MaintenanceSchedule extends \Google\Model
{
  
  public $startTime;

  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(MaintenanceSchedule::class, 'Google_Service_CloudAlloyDBAdmin_MaintenanceSchedule');
