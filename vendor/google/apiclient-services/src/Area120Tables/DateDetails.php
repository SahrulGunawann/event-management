<?php


namespace Google\Service\Area120Tables;

class DateDetails extends \Google\Model
{
  
  public $hasTime;

  
  public function setHasTime($hasTime)
  {
    $this->hasTime = $hasTime;
  }
  
  public function getHasTime()
  {
    return $this->hasTime;
  }
}


class_alias(DateDetails::class, 'Google_Service_Area120Tables_DateDetails');
