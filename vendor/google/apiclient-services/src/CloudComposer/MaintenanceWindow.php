<?php


namespace Google\Service\CloudComposer;

class MaintenanceWindow extends \Google\Model
{
  
  public $endTime;
  
  public $recurrence;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setRecurrence($recurrence)
  {
    $this->recurrence = $recurrence;
  }
  
  public function getRecurrence()
  {
    return $this->recurrence;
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


class_alias(MaintenanceWindow::class, 'Google_Service_CloudComposer_MaintenanceWindow');
