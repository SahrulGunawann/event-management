<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1ModifyOrgUnitPolicyRequest extends \Google\Model
{
  protected $policyTargetKeyType = GoogleChromePolicyV1PolicyTargetKey::class;
  protected $policyTargetKeyDataType = '';
  protected $policyValueType = GoogleChromePolicyV1PolicyValue::class;
  protected $policyValueDataType = '';
  
  public $updateMask;

  
  public function setPolicyTargetKey(GoogleChromePolicyV1PolicyTargetKey $policyTargetKey)
  {
    $this->policyTargetKey = $policyTargetKey;
  }
  
  public function getPolicyTargetKey()
  {
    return $this->policyTargetKey;
  }
  
  public function setPolicyValue(GoogleChromePolicyV1PolicyValue $policyValue)
  {
    $this->policyValue = $policyValue;
  }
  
  public function getPolicyValue()
  {
    return $this->policyValue;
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


class_alias(GoogleChromePolicyV1ModifyOrgUnitPolicyRequest::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1ModifyOrgUnitPolicyRequest');
