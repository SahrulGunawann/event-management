<?php


namespace Google\Service\GameServices;

class ScalingConfig extends \Google\Collection
{
  protected $collection_key = 'selectors';
  
  public $fleetAutoscalerSpec;
  
  public $name;
  protected $schedulesType = Schedule::class;
  protected $schedulesDataType = 'array';
  protected $selectorsType = LabelSelector::class;
  protected $selectorsDataType = 'array';

  
  public function setFleetAutoscalerSpec($fleetAutoscalerSpec)
  {
    $this->fleetAutoscalerSpec = $fleetAutoscalerSpec;
  }
  
  public function getFleetAutoscalerSpec()
  {
    return $this->fleetAutoscalerSpec;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSchedules($schedules)
  {
    $this->schedules = $schedules;
  }
  
  public function getSchedules()
  {
    return $this->schedules;
  }
  
  public function setSelectors($selectors)
  {
    $this->selectors = $selectors;
  }
  
  public function getSelectors()
  {
    return $this->selectors;
  }
}


class_alias(ScalingConfig::class, 'Google_Service_GameServices_ScalingConfig');
