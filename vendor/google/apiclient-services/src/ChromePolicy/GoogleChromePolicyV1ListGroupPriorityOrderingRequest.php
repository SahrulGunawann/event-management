<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1ListGroupPriorityOrderingRequest extends \Google\Model
{
  
  public $policyNamespace;
  protected $policyTargetKeyType = GoogleChromePolicyV1PolicyTargetKey::class;
  protected $policyTargetKeyDataType = '';

  
  public function setPolicyNamespace($policyNamespace)
  {
    $this->policyNamespace = $policyNamespace;
  }
  
  public function getPolicyNamespace()
  {
    return $this->policyNamespace;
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


class_alias(GoogleChromePolicyV1ListGroupPriorityOrderingRequest::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1ListGroupPriorityOrderingRequest');
