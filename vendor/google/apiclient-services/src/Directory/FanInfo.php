<?php


namespace Google\Service\Directory;

class FanInfo extends \Google\Model
{
  
  public $speedRpm;

  
  public function setSpeedRpm($speedRpm)
  {
    $this->speedRpm = $speedRpm;
  }
  
  public function getSpeedRpm()
  {
    return $this->speedRpm;
  }
}


class_alias(FanInfo::class, 'Google_Service_Directory_FanInfo');
