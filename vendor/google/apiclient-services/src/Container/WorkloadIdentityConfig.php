<?php


namespace Google\Service\Container;

class WorkloadIdentityConfig extends \Google\Model
{
  
  public $workloadPool;

  
  public function setWorkloadPool($workloadPool)
  {
    $this->workloadPool = $workloadPool;
  }
  
  public function getWorkloadPool()
  {
    return $this->workloadPool;
  }
}


class_alias(WorkloadIdentityConfig::class, 'Google_Service_Container_WorkloadIdentityConfig');
