<?php


namespace Google\Service\Compute;

class HealthCheckServiceReference extends \Google\Model
{
  
  public $healthCheckService;

  
  public function setHealthCheckService($healthCheckService)
  {
    $this->healthCheckService = $healthCheckService;
  }
  
  public function getHealthCheckService()
  {
    return $this->healthCheckService;
  }
}


class_alias(HealthCheckServiceReference::class, 'Google_Service_Compute_HealthCheckServiceReference');
