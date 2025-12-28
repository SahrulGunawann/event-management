<?php


namespace Google\Service\SQLAdmin;

class DenyMaintenancePeriod extends \Google\Model
{
  
  public $endDate;
  
  public $startDate;
  
  public $time;

  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setTime($time)
  {
    $this->time = $time;
  }
  
  public function getTime()
  {
    return $this->time;
  }
}


class_alias(DenyMaintenancePeriod::class, 'Google_Service_SQLAdmin_DenyMaintenancePeriod');
