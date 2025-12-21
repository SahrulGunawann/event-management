<?php


namespace Google\Service\GameServices;

class TargetFleetDetails extends \Google\Model
{
  protected $autoscalerType = TargetFleetAutoscaler::class;
  protected $autoscalerDataType = '';
  protected $fleetType = TargetFleet::class;
  protected $fleetDataType = '';

  
  public function setAutoscaler(TargetFleetAutoscaler $autoscaler)
  {
    $this->autoscaler = $autoscaler;
  }
  
  public function getAutoscaler()
  {
    return $this->autoscaler;
  }
  
  public function setFleet(TargetFleet $fleet)
  {
    $this->fleet = $fleet;
  }
  
  public function getFleet()
  {
    return $this->fleet;
  }
}


class_alias(TargetFleetDetails::class, 'Google_Service_GameServices_TargetFleetDetails');
