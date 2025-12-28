<?php


namespace Google\Service\BinaryAuthorization;

class SetIamPolicyRequest extends \Google\Model
{
  protected $policyType = IamPolicy::class;
  protected $policyDataType = '';

  
  public function setPolicy(IamPolicy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
}


class_alias(SetIamPolicyRequest::class, 'Google_Service_BinaryAuthorization_SetIamPolicyRequest');
