<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1UploadPolicyFileRequest extends \Google\Model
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


class_alias(GoogleChromePolicyV1UploadPolicyFileRequest::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1UploadPolicyFileRequest');
