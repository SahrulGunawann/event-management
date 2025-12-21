<?php


namespace Google\Service\CloudComposer;

class DatabaseConfig extends \Google\Model
{
  
  public $machineType;
  
  public $zone;

  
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


class_alias(DatabaseConfig::class, 'Google_Service_CloudComposer_DatabaseConfig');
