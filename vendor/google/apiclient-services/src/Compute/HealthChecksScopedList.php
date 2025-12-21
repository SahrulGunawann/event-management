<?php


namespace Google\Service\Compute;

class HealthChecksScopedList extends \Google\Collection
{
  protected $collection_key = 'healthChecks';
  protected $healthChecksType = HealthCheck::class;
  protected $healthChecksDataType = 'array';
  protected $warningType = HealthChecksScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setHealthChecks($healthChecks)
  {
    $this->healthChecks = $healthChecks;
  }
  
  public function getHealthChecks()
  {
    return $this->healthChecks;
  }
  
  public function setWarning(HealthChecksScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(HealthChecksScopedList::class, 'Google_Service_Compute_HealthChecksScopedList');
