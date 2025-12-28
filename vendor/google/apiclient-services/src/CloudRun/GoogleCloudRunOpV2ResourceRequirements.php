<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2ResourceRequirements extends \Google\Model
{
  
  public $cpuIdle;
  
  public $limits;

  
  public function setCpuIdle($cpuIdle)
  {
    $this->cpuIdle = $cpuIdle;
  }
  
  public function getCpuIdle()
  {
    return $this->cpuIdle;
  }
  
  public function setLimits($limits)
  {
    $this->limits = $limits;
  }
  
  public function getLimits()
  {
    return $this->limits;
  }
}


class_alias(GoogleCloudRunOpV2ResourceRequirements::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2ResourceRequirements');
