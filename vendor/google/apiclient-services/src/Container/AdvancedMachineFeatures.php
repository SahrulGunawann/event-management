<?php


namespace Google\Service\Container;

class AdvancedMachineFeatures extends \Google\Model
{
  
  public const PERFORMANCE_MONITORING_UNIT_PERFORMANCE_MONITORING_UNIT_UNSPECIFIED = 'PERFORMANCE_MONITORING_UNIT_UNSPECIFIED';
  
  public const PERFORMANCE_MONITORING_UNIT_ARCHITECTURAL = 'ARCHITECTURAL';
  
  public const PERFORMANCE_MONITORING_UNIT_STANDARD = 'STANDARD';
  
  public const PERFORMANCE_MONITORING_UNIT_ENHANCED = 'ENHANCED';
  
  public $enableNestedVirtualization;
  
  public $performanceMonitoringUnit;
  
  public $threadsPerCore;

  
  public function setEnableNestedVirtualization($enableNestedVirtualization)
  {
    $this->enableNestedVirtualization = $enableNestedVirtualization;
  }
  
  public function getEnableNestedVirtualization()
  {
    return $this->enableNestedVirtualization;
  }
  
  public function setPerformanceMonitoringUnit($performanceMonitoringUnit)
  {
    $this->performanceMonitoringUnit = $performanceMonitoringUnit;
  }
  
  public function getPerformanceMonitoringUnit()
  {
    return $this->performanceMonitoringUnit;
  }
  
  public function setThreadsPerCore($threadsPerCore)
  {
    $this->threadsPerCore = $threadsPerCore;
  }
  
  public function getThreadsPerCore()
  {
    return $this->threadsPerCore;
  }
}


class_alias(AdvancedMachineFeatures::class, 'Google_Service_Container_AdvancedMachineFeatures');
