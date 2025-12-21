<?php


namespace Google\Service\CloudLifeSciences;

class WorkerReleasedEvent extends \Google\Model
{
  
  public $instance;
  
  public $zone;

  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(WorkerReleasedEvent::class, 'Google_Service_CloudLifeSciences_WorkerReleasedEvent');
