<?php


namespace Google\Service\Compute;

class ResourcePolicyResourceStatus extends \Google\Model
{
  protected $instanceSchedulePolicyType = ResourcePolicyResourceStatusInstanceSchedulePolicyStatus::class;
  protected $instanceSchedulePolicyDataType = '';

  
  public function setInstanceSchedulePolicy(ResourcePolicyResourceStatusInstanceSchedulePolicyStatus $instanceSchedulePolicy)
  {
    $this->instanceSchedulePolicy = $instanceSchedulePolicy;
  }
  
  public function getInstanceSchedulePolicy()
  {
    return $this->instanceSchedulePolicy;
  }
}


class_alias(ResourcePolicyResourceStatus::class, 'Google_Service_Compute_ResourcePolicyResourceStatus');
