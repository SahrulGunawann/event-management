<?php


namespace Google\Service\Compute;

class InstanceGroupManagerAutoHealingPolicy extends \Google\Model
{
  
  public $healthCheck;
  
  public $initialDelaySec;

  
  public function setHealthCheck($healthCheck)
  {
    $this->healthCheck = $healthCheck;
  }
  
  public function getHealthCheck()
  {
    return $this->healthCheck;
  }
  
  public function setInitialDelaySec($initialDelaySec)
  {
    $this->initialDelaySec = $initialDelaySec;
  }
  
  public function getInitialDelaySec()
  {
    return $this->initialDelaySec;
  }
}


class_alias(InstanceGroupManagerAutoHealingPolicy::class, 'Google_Service_Compute_InstanceGroupManagerAutoHealingPolicy');
