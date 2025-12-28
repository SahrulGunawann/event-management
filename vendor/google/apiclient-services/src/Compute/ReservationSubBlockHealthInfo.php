<?php


namespace Google\Service\Compute;

class ReservationSubBlockHealthInfo extends \Google\Model
{
  
  public const HEALTH_STATUS_DEGRADED = 'DEGRADED';
  
  public const HEALTH_STATUS_HEALTHY = 'HEALTHY';
  
  public const HEALTH_STATUS_HEALTH_STATUS_UNSPECIFIED = 'HEALTH_STATUS_UNSPECIFIED';
  
  public $degradedHostCount;
  
  public $degradedInfraCount;
  
  public $healthStatus;
  
  public $healthyHostCount;
  
  public $healthyInfraCount;

  
  public function setDegradedHostCount($degradedHostCount)
  {
    $this->degradedHostCount = $degradedHostCount;
  }
  
  public function getDegradedHostCount()
  {
    return $this->degradedHostCount;
  }
  
  public function setDegradedInfraCount($degradedInfraCount)
  {
    $this->degradedInfraCount = $degradedInfraCount;
  }
  
  public function getDegradedInfraCount()
  {
    return $this->degradedInfraCount;
  }
  
  public function setHealthStatus($healthStatus)
  {
    $this->healthStatus = $healthStatus;
  }
  
  public function getHealthStatus()
  {
    return $this->healthStatus;
  }
  
  public function setHealthyHostCount($healthyHostCount)
  {
    $this->healthyHostCount = $healthyHostCount;
  }
  
  public function getHealthyHostCount()
  {
    return $this->healthyHostCount;
  }
  
  public function setHealthyInfraCount($healthyInfraCount)
  {
    $this->healthyInfraCount = $healthyInfraCount;
  }
  
  public function getHealthyInfraCount()
  {
    return $this->healthyInfraCount;
  }
}


class_alias(ReservationSubBlockHealthInfo::class, 'Google_Service_Compute_ReservationSubBlockHealthInfo');
