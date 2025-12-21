<?php


namespace Google\Service\Compute;

class TargetPoolsRemoveHealthCheckRequest extends \Google\Collection
{
  protected $collection_key = 'healthChecks';
  protected $healthChecksType = HealthCheckReference::class;
  protected $healthChecksDataType = 'array';

  
  public function setHealthChecks($healthChecks)
  {
    $this->healthChecks = $healthChecks;
  }
  
  public function getHealthChecks()
  {
    return $this->healthChecks;
  }
}


class_alias(TargetPoolsRemoveHealthCheckRequest::class, 'Google_Service_Compute_TargetPoolsRemoveHealthCheckRequest');
