<?php


namespace Google\Service\ArtifactRegistry;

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


class_alias(SetIamPolicyRequest::class, 'Google_Service_ArtifactRegistry_SetIamPolicyRequest');
