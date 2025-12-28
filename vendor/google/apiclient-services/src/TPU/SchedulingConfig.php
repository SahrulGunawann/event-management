<?php


namespace Google\Service\TPU;

class SchedulingConfig extends \Google\Model
{
  
  public $preemptible;
  
  public $reserved;
  
  public $spot;

  
  public function setPreemptible($preemptible)
  {
    $this->preemptible = $preemptible;
  }
  
  public function getPreemptible()
  {
    return $this->preemptible;
  }
  
  public function setReserved($reserved)
  {
    $this->reserved = $reserved;
  }
  
  public function getReserved()
  {
    return $this->reserved;
  }
  
  public function setSpot($spot)
  {
    $this->spot = $spot;
  }
  
  public function getSpot()
  {
    return $this->spot;
  }
}


class_alias(SchedulingConfig::class, 'Google_Service_TPU_SchedulingConfig');
