<?php


namespace Google\Service\Directory;

class ChromeOsDeviceActiveTimeRanges extends \Google\Model
{
  
  public $activeTime;
  
  public $date;

  
  public function setActiveTime($activeTime)
  {
    $this->activeTime = $activeTime;
  }
  
  public function getActiveTime()
  {
    return $this->activeTime;
  }
  
  public function setDate($date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
}


class_alias(ChromeOsDeviceActiveTimeRanges::class, 'Google_Service_Directory_ChromeOsDeviceActiveTimeRanges');
