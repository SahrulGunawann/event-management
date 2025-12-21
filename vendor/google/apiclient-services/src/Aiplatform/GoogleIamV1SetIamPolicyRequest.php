<?php


namespace Google\Service\Aiplatform;

class GoogleIamV1SetIamPolicyRequest extends \Google\Model
{
  protected $policyType = GoogleIamV1Policy::class;
  protected $policyDataType = '';

  
  public function setPolicy(GoogleIamV1Policy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
}


class_alias(GoogleIamV1SetIamPolicyRequest::class, 'Google_Service_Aiplatform_GoogleIamV1SetIamPolicyRequest');
