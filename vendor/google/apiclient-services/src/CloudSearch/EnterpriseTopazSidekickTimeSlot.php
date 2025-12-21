<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickTimeSlot extends \Google\Model
{
  
  public $endTimeDay;
  
  public $endTimeHourAndMinute;
  
  public $endTimeInMillis;
  
  public $startTimeDay;
  
  public $startTimeHourAndMinute;
  
  public $startTimeInMillis;

  
  public function setEndTimeDay($endTimeDay)
  {
    $this->endTimeDay = $endTimeDay;
  }
  
  public function getEndTimeDay()
  {
    return $this->endTimeDay;
  }
  
  public function setEndTimeHourAndMinute($endTimeHourAndMinute)
  {
    $this->endTimeHourAndMinute = $endTimeHourAndMinute;
  }
  
  public function getEndTimeHourAndMinute()
  {
    return $this->endTimeHourAndMinute;
  }
  
  public function setEndTimeInMillis($endTimeInMillis)
  {
    $this->endTimeInMillis = $endTimeInMillis;
  }
  
  public function getEndTimeInMillis()
  {
    return $this->endTimeInMillis;
  }
  
  public function setStartTimeDay($startTimeDay)
  {
    $this->startTimeDay = $startTimeDay;
  }
  
  public function getStartTimeDay()
  {
    return $this->startTimeDay;
  }
  
  public function setStartTimeHourAndMinute($startTimeHourAndMinute)
  {
    $this->startTimeHourAndMinute = $startTimeHourAndMinute;
  }
  
  public function getStartTimeHourAndMinute()
  {
    return $this->startTimeHourAndMinute;
  }
  
  public function setStartTimeInMillis($startTimeInMillis)
  {
    $this->startTimeInMillis = $startTimeInMillis;
  }
  
  public function getStartTimeInMillis()
  {
    return $this->startTimeInMillis;
  }
}


class_alias(EnterpriseTopazSidekickTimeSlot::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickTimeSlot');
