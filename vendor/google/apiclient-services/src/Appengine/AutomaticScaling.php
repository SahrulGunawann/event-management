<?php


namespace Google\Service\Appengine;

class AutomaticScaling extends \Google\Model
{
  
  public $coolDownPeriod;
  protected $cpuUtilizationType = CpuUtilization::class;
  protected $cpuUtilizationDataType = '';
  protected $diskUtilizationType = DiskUtilization::class;
  protected $diskUtilizationDataType = '';
  
  public $maxConcurrentRequests;
  
  public $maxIdleInstances;
  
  public $maxPendingLatency;
  
  public $maxTotalInstances;
  
  public $minIdleInstances;
  
  public $minPendingLatency;
  
  public $minTotalInstances;
  protected $networkUtilizationType = NetworkUtilization::class;
  protected $networkUtilizationDataType = '';
  protected $requestUtilizationType = RequestUtilization::class;
  protected $requestUtilizationDataType = '';
  protected $standardSchedulerSettingsType = StandardSchedulerSettings::class;
  protected $standardSchedulerSettingsDataType = '';

  
  public function setCoolDownPeriod($coolDownPeriod)
  {
    $this->coolDownPeriod = $coolDownPeriod;
  }
  
  public function getCoolDownPeriod()
  {
    return $this->coolDownPeriod;
  }
  
  public function setCpuUtilization(CpuUtilization $cpuUtilization)
  {
    $this->cpuUtilization = $cpuUtilization;
  }
  
  public function getCpuUtilization()
  {
    return $this->cpuUtilization;
  }
  
  public function setDiskUtilization(DiskUtilization $diskUtilization)
  {
    $this->diskUtilization = $diskUtilization;
  }
  
  public function getDiskUtilization()
  {
    return $this->diskUtilization;
  }
  
  public function setMaxConcurrentRequests($maxConcurrentRequests)
  {
    $this->maxConcurrentRequests = $maxConcurrentRequests;
  }
  
  public function getMaxConcurrentRequests()
  {
    return $this->maxConcurrentRequests;
  }
  
  public function setMaxIdleInstances($maxIdleInstances)
  {
    $this->maxIdleInstances = $maxIdleInstances;
  }
  
  public function getMaxIdleInstances()
  {
    return $this->maxIdleInstances;
  }
  
  public function setMaxPendingLatency($maxPendingLatency)
  {
    $this->maxPendingLatency = $maxPendingLatency;
  }
  
  public function getMaxPendingLatency()
  {
    return $this->maxPendingLatency;
  }
  
  public function setMaxTotalInstances($maxTotalInstances)
  {
    $this->maxTotalInstances = $maxTotalInstances;
  }
  
  public function getMaxTotalInstances()
  {
    return $this->maxTotalInstances;
  }
  
  public function setMinIdleInstances($minIdleInstances)
  {
    $this->minIdleInstances = $minIdleInstances;
  }
  
  public function getMinIdleInstances()
  {
    return $this->minIdleInstances;
  }
  
  public function setMinPendingLatency($minPendingLatency)
  {
    $this->minPendingLatency = $minPendingLatency;
  }
  
  public function getMinPendingLatency()
  {
    return $this->minPendingLatency;
  }
  
  public function setMinTotalInstances($minTotalInstances)
  {
    $this->minTotalInstances = $minTotalInstances;
  }
  
  public function getMinTotalInstances()
  {
    return $this->minTotalInstances;
  }
  
  public function setNetworkUtilization(NetworkUtilization $networkUtilization)
  {
    $this->networkUtilization = $networkUtilization;
  }
  
  public function getNetworkUtilization()
  {
    return $this->networkUtilization;
  }
  
  public function setRequestUtilization(RequestUtilization $requestUtilization)
  {
    $this->requestUtilization = $requestUtilization;
  }
  
  public function getRequestUtilization()
  {
    return $this->requestUtilization;
  }
  
  public function setStandardSchedulerSettings(StandardSchedulerSettings $standardSchedulerSettings)
  {
    $this->standardSchedulerSettings = $standardSchedulerSettings;
  }
  
  public function getStandardSchedulerSettings()
  {
    return $this->standardSchedulerSettings;
  }
}


class_alias(AutomaticScaling::class, 'Google_Service_Appengine_AutomaticScaling');
