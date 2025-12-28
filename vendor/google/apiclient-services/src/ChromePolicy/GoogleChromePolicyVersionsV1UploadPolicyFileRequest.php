<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1UploadPolicyFileRequest extends \Google\Model
{
  
  public $policyField;

  
  public function setPolicyField($policyField)
  {
    $this->policyField = $policyField;
  }
  
  public function getPolicyField()
  {
    return $this->policyField;
  }
}


class_alias(GoogleChromePolicyVersionsV1UploadPolicyFileRequest::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1UploadPolicyFileRequest');
