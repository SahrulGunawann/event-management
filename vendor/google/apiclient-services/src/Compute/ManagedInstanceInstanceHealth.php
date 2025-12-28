<?php


namespace Google\Service\Compute;

class ManagedInstanceInstanceHealth extends \Google\Model
{
  
  public const DETAILED_HEALTH_STATE_DRAINING = 'DRAINING';
  
  public const DETAILED_HEALTH_STATE_HEALTHY = 'HEALTHY';
  
  public const DETAILED_HEALTH_STATE_TIMEOUT = 'TIMEOUT';
  
  public const DETAILED_HEALTH_STATE_UNHEALTHY = 'UNHEALTHY';
  
  public const DETAILED_HEALTH_STATE_UNKNOWN = 'UNKNOWN';
  
  public $detailedHealthState;
  
  public $healthCheck;

  
  public function setDetailedHealthState($detailedHealthState)
  {
    $this->detailedHealthState = $detailedHealthState;
  }
  
  public function getDetailedHealthState()
  {
    return $this->detailedHealthState;
  }
  
  public function setHealthCheck($healthCheck)
  {
    $this->healthCheck = $healthCheck;
  }
  
  public function getHealthCheck()
  {
    return $this->healthCheck;
  }
}


class_alias(ManagedInstanceInstanceHealth::class, 'Google_Service_Compute_ManagedInstanceInstanceHealth');
