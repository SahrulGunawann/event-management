<?php


namespace Google\Service\Compute;

class HealthCheckLogConfig extends \Google\Model
{
  
  public $enable;

  
  public function setEnable($enable)
  {
    $this->enable = $enable;
  }
  
  public function getEnable()
  {
    return $this->enable;
  }
}


class_alias(HealthCheckLogConfig::class, 'Google_Service_Compute_HealthCheckLogConfig');
