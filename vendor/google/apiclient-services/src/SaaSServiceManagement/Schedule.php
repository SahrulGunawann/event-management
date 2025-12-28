<?php


namespace Google\Service\SaaSServiceManagement;

class Schedule extends \Google\Model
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


class_alias(Schedule::class, 'Google_Service_SaaSServiceManagement_Schedule');
