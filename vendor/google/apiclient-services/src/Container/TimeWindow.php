<?php


namespace Google\Service\Container;

class TimeWindow extends \Google\Model
{
  
  public $endTime;
  protected $maintenanceExclusionOptionsType = MaintenanceExclusionOptions::class;
  protected $maintenanceExclusionOptionsDataType = '';
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setMaintenanceExclusionOptions(MaintenanceExclusionOptions $maintenanceExclusionOptions)
  {
    $this->maintenanceExclusionOptions = $maintenanceExclusionOptions;
  }
  
  public function getMaintenanceExclusionOptions()
  {
    return $this->maintenanceExclusionOptions;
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


class_alias(TimeWindow::class, 'Google_Service_Container_TimeWindow');
