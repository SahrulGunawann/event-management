<?php


namespace Google\Service\Monitoring;

class Trigger extends \Google\Model
{
  
  public $count;
  
  public $percent;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  public function setPercent($percent)
  {
    $this->percent = $percent;
  }
  public function getPercent()
  {
    return $this->percent;
  }
}


class_alias(Trigger::class, 'Google_Service_Monitoring_Trigger');
