<?php


namespace Google\Service\Compute;

class ResourcePolicyGroupPlacementPolicy extends \Google\Model
{
  public const COLLOCATION_COLLOCATED = 'COLLOCATED';
  public const COLLOCATION_UNSPECIFIED_COLLOCATION = 'UNSPECIFIED_COLLOCATION';
  
  public $availabilityDomainCount;
  
  public $collocation;
  
  public $gpuTopology;
  
  public $vmCount;

  
  public function setAvailabilityDomainCount($availabilityDomainCount)
  {
    $this->availabilityDomainCount = $availabilityDomainCount;
  }
  
  public function getAvailabilityDomainCount()
  {
    return $this->availabilityDomainCount;
  }
  
  public function setCollocation($collocation)
  {
    $this->collocation = $collocation;
  }
  
  public function getCollocation()
  {
    return $this->collocation;
  }
  
  public function setGpuTopology($gpuTopology)
  {
    $this->gpuTopology = $gpuTopology;
  }
  
  public function getGpuTopology()
  {
    return $this->gpuTopology;
  }
  
  public function setVmCount($vmCount)
  {
    $this->vmCount = $vmCount;
  }
  
  public function getVmCount()
  {
    return $this->vmCount;
  }
}


class_alias(ResourcePolicyGroupPlacementPolicy::class, 'Google_Service_Compute_ResourcePolicyGroupPlacementPolicy');
