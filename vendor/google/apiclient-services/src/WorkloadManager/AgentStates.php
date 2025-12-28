<?php


namespace Google\Service\WorkloadManager;

class AgentStates extends \Google\Model
{
  
  public $availableVersion;
  protected $hanaMonitoringType = ServiceStates::class;
  protected $hanaMonitoringDataType = '';
  
  public $installedVersion;
  
  public $isFullyEnabled;
  protected $processMetricsType = ServiceStates::class;
  protected $processMetricsDataType = '';
  protected $systemDiscoveryType = ServiceStates::class;
  protected $systemDiscoveryDataType = '';

  
  public function setAvailableVersion($availableVersion)
  {
    $this->availableVersion = $availableVersion;
  }
  
  public function getAvailableVersion()
  {
    return $this->availableVersion;
  }
  
  public function setHanaMonitoring(ServiceStates $hanaMonitoring)
  {
    $this->hanaMonitoring = $hanaMonitoring;
  }
  
  public function getHanaMonitoring()
  {
    return $this->hanaMonitoring;
  }
  
  public function setInstalledVersion($installedVersion)
  {
    $this->installedVersion = $installedVersion;
  }
  
  public function getInstalledVersion()
  {
    return $this->installedVersion;
  }
  
  public function setIsFullyEnabled($isFullyEnabled)
  {
    $this->isFullyEnabled = $isFullyEnabled;
  }
  
  public function getIsFullyEnabled()
  {
    return $this->isFullyEnabled;
  }
  
  public function setProcessMetrics(ServiceStates $processMetrics)
  {
    $this->processMetrics = $processMetrics;
  }
  
  public function getProcessMetrics()
  {
    return $this->processMetrics;
  }
  
  public function setSystemDiscovery(ServiceStates $systemDiscovery)
  {
    $this->systemDiscovery = $systemDiscovery;
  }
  
  public function getSystemDiscovery()
  {
    return $this->systemDiscovery;
  }
}


class_alias(AgentStates::class, 'Google_Service_WorkloadManager_AgentStates');
