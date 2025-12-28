<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2ResourceRequirements extends \Google\Model
{
  
  public $cpuIdle;
  
  public $limits;
  
  public $startupCpuBoost;

  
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
  
  public function setStartupCpuBoost($startupCpuBoost)
  {
    $this->startupCpuBoost = $startupCpuBoost;
  }
  
  public function getStartupCpuBoost()
  {
    return $this->startupCpuBoost;
  }
}


class_alias(GoogleCloudRunV2ResourceRequirements::class, 'Google_Service_CloudRun_GoogleCloudRunV2ResourceRequirements');
