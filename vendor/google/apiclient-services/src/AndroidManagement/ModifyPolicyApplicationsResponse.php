<?php


namespace Google\Service\AndroidManagement;

class ModifyPolicyApplicationsResponse extends \Google\Model
{
  protected $policyType = Policy::class;
  protected $policyDataType = '';

  
  public function setPolicy(Policy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
}


class_alias(ModifyPolicyApplicationsResponse::class, 'Google_Service_AndroidManagement_ModifyPolicyApplicationsResponse');
