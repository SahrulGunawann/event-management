<?php


namespace Google\Service\Compute;

class InstanceGroupManagerResourcePolicies extends \Google\Model
{
  
  public $workloadPolicy;

  
  public function setWorkloadPolicy($workloadPolicy)
  {
    $this->workloadPolicy = $workloadPolicy;
  }
  
  public function getWorkloadPolicy()
  {
    return $this->workloadPolicy;
  }
}


class_alias(InstanceGroupManagerResourcePolicies::class, 'Google_Service_Compute_InstanceGroupManagerResourcePolicies');
