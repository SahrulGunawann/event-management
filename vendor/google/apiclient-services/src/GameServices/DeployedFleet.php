<?php


namespace Google\Service\GameServices;

class DeployedFleet extends \Google\Model
{
  
  public $fleet;
  
  public $fleetSpec;
  protected $specSourceType = SpecSource::class;
  protected $specSourceDataType = '';
  protected $statusType = DeployedFleetStatus::class;
  protected $statusDataType = '';

  
  public function setFleet($fleet)
  {
    $this->fleet = $fleet;
  }
  
  public function getFleet()
  {
    return $this->fleet;
  }
  
  public function setFleetSpec($fleetSpec)
  {
    $this->fleetSpec = $fleetSpec;
  }
  
  public function getFleetSpec()
  {
    return $this->fleetSpec;
  }
  
  public function setSpecSource(SpecSource $specSource)
  {
    $this->specSource = $specSource;
  }
  
  public function getSpecSource()
  {
    return $this->specSource;
  }
  
  public function setStatus(DeployedFleetStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(DeployedFleet::class, 'Google_Service_GameServices_DeployedFleet');
