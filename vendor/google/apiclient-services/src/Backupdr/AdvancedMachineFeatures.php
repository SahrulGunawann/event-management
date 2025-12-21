<?php


namespace Google\Service\Backupdr;

class AdvancedMachineFeatures extends \Google\Model
{
  
  public $enableNestedVirtualization;
  
  public $enableUefiNetworking;
  
  public $threadsPerCore;
  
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
  
  public function setThreadsPerCore($threadsPerCore)
  {
    $this->threadsPerCore = $threadsPerCore;
  }
  
  public function getThreadsPerCore()
  {
    return $this->threadsPerCore;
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


class_alias(AdvancedMachineFeatures::class, 'Google_Service_Backupdr_AdvancedMachineFeatures');
