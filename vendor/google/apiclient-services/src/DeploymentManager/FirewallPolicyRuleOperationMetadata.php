<?php


namespace Google\Service\DeploymentManager;

class FirewallPolicyRuleOperationMetadata extends \Google\Model
{
  
  public $allocatedPriority;

  
  public function setAllocatedPriority($allocatedPriority)
  {
    $this->allocatedPriority = $allocatedPriority;
  }
  
  public function getAllocatedPriority()
  {
    return $this->allocatedPriority;
  }
}


class_alias(FirewallPolicyRuleOperationMetadata::class, 'Google_Service_DeploymentManager_FirewallPolicyRuleOperationMetadata');
