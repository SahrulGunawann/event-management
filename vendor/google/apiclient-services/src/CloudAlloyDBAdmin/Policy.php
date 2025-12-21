<?php


namespace Google\Service\CloudAlloyDBAdmin;

class Policy extends \Google\Model
{
  
  public $coolDownPeriodSec;
  protected $cpuUtilizationType = CpuUtilization::class;
  protected $cpuUtilizationDataType = '';
  
  public $enabled;
  
  public $maxNodeCount;

  
  public function setCoolDownPeriodSec($coolDownPeriodSec)
  {
    $this->coolDownPeriodSec = $coolDownPeriodSec;
  }
  
  public function getCoolDownPeriodSec()
  {
    return $this->coolDownPeriodSec;
  }
  
  public function setCpuUtilization(CpuUtilization $cpuUtilization)
  {
    $this->cpuUtilization = $cpuUtilization;
  }
  
  public function getCpuUtilization()
  {
    return $this->cpuUtilization;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setMaxNodeCount($maxNodeCount)
  {
    $this->maxNodeCount = $maxNodeCount;
  }
  
  public function getMaxNodeCount()
  {
    return $this->maxNodeCount;
  }
}


class_alias(Policy::class, 'Google_Service_CloudAlloyDBAdmin_Policy');
