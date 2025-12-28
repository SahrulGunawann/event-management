<?php


namespace Google\Service\GameServices;

class DeployedFleetAutoscaler extends \Google\Model
{
  
  public $autoscaler;
  
  public $fleetAutoscalerSpec;
  protected $specSourceType = SpecSource::class;
  protected $specSourceDataType = '';

  
  public function setAutoscaler($autoscaler)
  {
    $this->autoscaler = $autoscaler;
  }
  
  public function getAutoscaler()
  {
    return $this->autoscaler;
  }
  
  public function setFleetAutoscalerSpec($fleetAutoscalerSpec)
  {
    $this->fleetAutoscalerSpec = $fleetAutoscalerSpec;
  }
  
  public function getFleetAutoscalerSpec()
  {
    return $this->fleetAutoscalerSpec;
  }
  
  public function setSpecSource(SpecSource $specSource)
  {
    $this->specSource = $specSource;
  }
  
  public function getSpecSource()
  {
    return $this->specSource;
  }
}


class_alias(DeployedFleetAutoscaler::class, 'Google_Service_GameServices_DeployedFleetAutoscaler');
