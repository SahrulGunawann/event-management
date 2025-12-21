<?php


namespace Google\Service\ContainerAnalysis;

class SetIamPolicyRequest extends \Google\Model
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


class_alias(SetIamPolicyRequest::class, 'Google_Service_ContainerAnalysis_SetIamPolicyRequest');
