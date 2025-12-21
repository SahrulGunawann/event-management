<?php


namespace Google\Service\HangoutsChat;

class TimeInput extends \Google\Model
{
  
  public $hours;
  
  public $minutes;

  
  public function setHours($hours)
  {
    $this->hours = $hours;
  }
  
  public function getHours()
  {
    return $this->hours;
  }
  
  public function setMinutes($minutes)
  {
    $this->minutes = $minutes;
  }
  
  public function getMinutes()
  {
    return $this->minutes;
  }
}


class_alias(TimeInput::class, 'Google_Service_HangoutsChat_TimeInput');
