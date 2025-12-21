<?php


namespace Google\Service\Compute;

class AdvancedMachineFeatures extends \Google\Model
{
  
  public const PERFORMANCE_MONITORING_UNIT_ARCHITECTURAL = 'ARCHITECTURAL';
  
  public const PERFORMANCE_MONITORING_UNIT_ENHANCED = 'ENHANCED';
  public const PERFORMANCE_MONITORING_UNIT_PERFORMANCE_MONITORING_UNIT_UNSPECIFIED = 'PERFORMANCE_MONITORING_UNIT_UNSPECIFIED';
  
  public const PERFORMANCE_MONITORING_UNIT_STANDARD = 'STANDARD';
  
  public $enableNestedVirtualization;
  
  public $enableUefiNetworking;
  
  public $performanceMonitoringUnit;
  
  public $threadsPerCore;
  
  public $turboMode;
  
  public $visibleCoreCount;

  
  public function setEnableNestedVirtualization($enableNestedVirtualization)
  {
    $this->enableNestedVirtualization = $enableNestedVirtualization;
  }
  
  public function getEnableNestedVirtualization()
  {
    return $this->enableNestedVirtualization;
  }
  
  public function setEnableUefiNetworking($enableUefiNetworking)
  {
    $this->enableUefiNetworking = $enableUefiNetworking;
  }
  
  public function getEnableUefiNetworking()
  {
    return $this->enableUefiNetworking;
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
  
  public function setTurboMode($turboMode)
  {
    $this->turboMode = $turboMode;
  }
  
  public function getTurboMode()
  {
    return $this->turboMode;
  }
  
  public function setVisibleCoreCount($visibleCoreCount)
  {
    $this->visibleCoreCount = $visibleCoreCount;
  }
  
  public function getVisibleCoreCount()
  {
    return $this->visibleCoreCount;
  }
}


class_alias(AdvancedMachineFeatures::class, 'Google_Service_Compute_AdvancedMachineFeatures');
