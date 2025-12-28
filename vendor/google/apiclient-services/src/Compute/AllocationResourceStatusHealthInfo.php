<?php


namespace Google\Service\Compute;

class AllocationResourceStatusHealthInfo extends \Google\Model
{
  
  public const HEALTH_STATUS_DEGRADED = 'DEGRADED';
  
  public const HEALTH_STATUS_HEALTHY = 'HEALTHY';
  
  public const HEALTH_STATUS_HEALTH_STATUS_UNSPECIFIED = 'HEALTH_STATUS_UNSPECIFIED';
  
  public $degradedBlockCount;
  
  public $healthStatus;
  
  public $healthyBlockCount;

  
  public function setDegradedBlockCount($degradedBlockCount)
  {
    $this->degradedBlockCount = $degradedBlockCount;
  }
  
  public function getDegradedBlockCount()
  {
    return $this->degradedBlockCount;
  }
  
  public function setHealthStatus($healthStatus)
  {
    $this->healthStatus = $healthStatus;
  }
  
  public function getHealthStatus()
  {
    return $this->healthStatus;
  }
  
  public function setHealthyBlockCount($healthyBlockCount)
  {
    $this->healthyBlockCount = $healthyBlockCount;
  }
  
  public function getHealthyBlockCount()
  {
    return $this->healthyBlockCount;
  }
}


class_alias(AllocationResourceStatusHealthInfo::class, 'Google_Service_Compute_AllocationResourceStatusHealthInfo');
