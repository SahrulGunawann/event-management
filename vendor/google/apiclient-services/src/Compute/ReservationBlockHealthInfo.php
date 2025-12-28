<?php


namespace Google\Service\Compute;

class ReservationBlockHealthInfo extends \Google\Model
{
  
  public const HEALTH_STATUS_DEGRADED = 'DEGRADED';
  
  public const HEALTH_STATUS_HEALTHY = 'HEALTHY';
  
  public const HEALTH_STATUS_HEALTH_STATUS_UNSPECIFIED = 'HEALTH_STATUS_UNSPECIFIED';
  
  public $degradedSubBlockCount;
  
  public $healthStatus;
  
  public $healthySubBlockCount;

  
  public function setDegradedSubBlockCount($degradedSubBlockCount)
  {
    $this->degradedSubBlockCount = $degradedSubBlockCount;
  }
  
  public function getDegradedSubBlockCount()
  {
    return $this->degradedSubBlockCount;
  }
  
  public function setHealthStatus($healthStatus)
  {
    $this->healthStatus = $healthStatus;
  }
  
  public function getHealthStatus()
  {
    return $this->healthStatus;
  }
  
  public function setHealthySubBlockCount($healthySubBlockCount)
  {
    $this->healthySubBlockCount = $healthySubBlockCount;
  }
  
  public function getHealthySubBlockCount()
  {
    return $this->healthySubBlockCount;
  }
}


class_alias(ReservationBlockHealthInfo::class, 'Google_Service_Compute_ReservationBlockHealthInfo');
