<?php


namespace Google\Service\Forms;

class TimeQuestion extends \Google\Model
{
  
  public $duration;

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
}


class_alias(TimeQuestion::class, 'Google_Service_Forms_TimeQuestion');
