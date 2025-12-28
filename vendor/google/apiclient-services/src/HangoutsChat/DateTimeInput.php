<?php


namespace Google\Service\HangoutsChat;

class DateTimeInput extends \Google\Model
{
  
  public $hasDate;
  
  public $hasTime;
  
  public $msSinceEpoch;

  
  public function setHasDate($hasDate)
  {
    $this->hasDate = $hasDate;
  }
  
  public function getHasDate()
  {
    return $this->hasDate;
  }
  
  public function setHasTime($hasTime)
  {
    $this->hasTime = $hasTime;
  }
  
  public function getHasTime()
  {
    return $this->hasTime;
  }
  
  public function setMsSinceEpoch($msSinceEpoch)
  {
    $this->msSinceEpoch = $msSinceEpoch;
  }
  
  public function getMsSinceEpoch()
  {
    return $this->msSinceEpoch;
  }
}


class_alias(DateTimeInput::class, 'Google_Service_HangoutsChat_DateTimeInput');
