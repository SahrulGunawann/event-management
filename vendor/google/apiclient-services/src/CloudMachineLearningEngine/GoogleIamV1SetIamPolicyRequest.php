<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleIamV1SetIamPolicyRequest extends \Google\Model
{
  protected $policyType = GoogleIamV1Policy::class;
  protected $policyDataType = '';
  
  public $updateMask;

  
  public function setPolicy(GoogleIamV1Policy $policy)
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


class_alias(GoogleIamV1SetIamPolicyRequest::class, 'Google_Service_CloudMachineLearningEngine_GoogleIamV1SetIamPolicyRequest');
