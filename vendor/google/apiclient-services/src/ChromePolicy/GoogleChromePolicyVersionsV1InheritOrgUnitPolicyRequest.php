<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1InheritOrgUnitPolicyRequest extends \Google\Model
{
  
  public $policySchema;
  protected $policyTargetKeyType = GoogleChromePolicyVersionsV1PolicyTargetKey::class;
  protected $policyTargetKeyDataType = '';

  
  public function setPolicySchema($policySchema)
  {
    $this->policySchema = $policySchema;
  }
  
  public function getPolicySchema()
  {
    return $this->policySchema;
  }
  
  public function setPolicyTargetKey(GoogleChromePolicyVersionsV1PolicyTargetKey $policyTargetKey)
  {
    $this->policyTargetKey = $policyTargetKey;
  }
  
  public function getPolicyTargetKey()
  {
    return $this->policyTargetKey;
  }
}


class_alias(GoogleChromePolicyVersionsV1InheritOrgUnitPolicyRequest::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1InheritOrgUnitPolicyRequest');
