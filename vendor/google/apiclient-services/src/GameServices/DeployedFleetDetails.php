<?php


namespace Google\Service\GameServices;

class DeployedFleetDetails extends \Google\Model
{
  protected $deployedAutoscalerType = DeployedFleetAutoscaler::class;
  protected $deployedAutoscalerDataType = '';
  protected $deployedFleetType = DeployedFleet::class;
  protected $deployedFleetDataType = '';

  
  public function setDeployedAutoscaler(DeployedFleetAutoscaler $deployedAutoscaler)
  {
    $this->deployedAutoscaler = $deployedAutoscaler;
  }
  
  public function getDeployedAutoscaler()
  {
    return $this->deployedAutoscaler;
  }
  
  public function setDeployedFleet(DeployedFleet $deployedFleet)
  {
    $this->deployedFleet = $deployedFleet;
  }
  
  public function getDeployedFleet()
  {
    return $this->deployedFleet;
  }
}


class_alias(DeployedFleetDetails::class, 'Google_Service_GameServices_DeployedFleetDetails');
