<?php


namespace Google\Service\CloudLifeSciences;

class WorkerAssignedEvent extends \Google\Model
{
  
  public $instance;
  
  public $machineType;
  
  public $zone;

  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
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


class_alias(WorkerAssignedEvent::class, 'Google_Service_CloudLifeSciences_WorkerAssignedEvent');
