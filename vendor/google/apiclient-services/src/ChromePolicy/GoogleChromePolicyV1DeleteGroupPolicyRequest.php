<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1DeleteGroupPolicyRequest extends \Google\Model
{
  
  public $policySchema;
  protected $policyTargetKeyType = GoogleChromePolicyV1PolicyTargetKey::class;
  protected $policyTargetKeyDataType = '';

  
  public function setPolicySchema($policySchema)
  {
    $this->policySchema = $policySchema;
  }
  
  public function getPolicySchema()
  {
    return $this->policySchema;
  }
  
  public function setPolicyTargetKey(GoogleChromePolicyV1PolicyTargetKey $policyTargetKey)
  {
    $this->policyTargetKey = $policyTargetKey;
  }
  
  public function getPolicyTargetKey()
  {
    return $this->policyTargetKey;
  }
}


class_alias(GoogleChromePolicyV1DeleteGroupPolicyRequest::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1DeleteGroupPolicyRequest');
