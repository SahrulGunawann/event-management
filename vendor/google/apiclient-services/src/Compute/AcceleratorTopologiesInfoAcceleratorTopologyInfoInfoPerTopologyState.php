<?php


namespace Google\Service\Compute;

class AcceleratorTopologiesInfoAcceleratorTopologyInfoInfoPerTopologyState extends \Google\Model
{
  
  public const STATE_AVAILABLE = 'AVAILABLE';
  
  public const STATE_DEGRADED = 'DEGRADED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_TOPOLOGY_STATE_UNSPECIFIED = 'TOPOLOGY_STATE_UNSPECIFIED';
  
  public const STATE_UNHEALTHY = 'UNHEALTHY';
  
  public $count;
  
  public $state;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(AcceleratorTopologiesInfoAcceleratorTopologyInfoInfoPerTopologyState::class, 'Google_Service_Compute_AcceleratorTopologiesInfoAcceleratorTopologyInfoInfoPerTopologyState');
