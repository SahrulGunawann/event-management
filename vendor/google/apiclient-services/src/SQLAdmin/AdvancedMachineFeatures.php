<?php


namespace Google\Service\SQLAdmin;

class AdvancedMachineFeatures extends \Google\Model
{
  
  public $threadsPerCore;

  
  public function setThreadsPerCore($threadsPerCore)
  {
    $this->threadsPerCore = $threadsPerCore;
  }
  
  public function getThreadsPerCore()
  {
    return $this->threadsPerCore;
  }
}


class_alias(AdvancedMachineFeatures::class, 'Google_Service_SQLAdmin_AdvancedMachineFeatures');
