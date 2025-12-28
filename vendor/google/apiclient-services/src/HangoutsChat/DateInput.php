<?php


namespace Google\Service\HangoutsChat;

class DateInput extends \Google\Model
{
  
  public $msSinceEpoch;

  
  public function setMsSinceEpoch($msSinceEpoch)
  {
    $this->msSinceEpoch = $msSinceEpoch;
  }
  
  public function getMsSinceEpoch()
  {
    return $this->msSinceEpoch;
  }
}


class_alias(DateInput::class, 'Google_Service_HangoutsChat_DateInput');
