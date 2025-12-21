<?php


namespace Google\Service\CertificateAuthorityService;

class SetIamPolicyRequest extends \Google\Model
{
  protected $policyType = Policy::class;
  protected $policyDataType = '';
  
  public $updateMask;

  
  public function setPolicy(Policy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(SetIamPolicyRequest::class, 'Google_Service_CertificateAuthorityService_SetIamPolicyRequest');
