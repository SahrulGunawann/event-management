<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1FirewallPolicyAssessment extends \Google\Model
{
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  protected $firewallPolicyType = GoogleCloudRecaptchaenterpriseV1FirewallPolicy::class;
  protected $firewallPolicyDataType = '';

  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setFirewallPolicy(GoogleCloudRecaptchaenterpriseV1FirewallPolicy $firewallPolicy)
  {
    $this->firewallPolicy = $firewallPolicy;
  }
  
  public function getFirewallPolicy()
  {
    return $this->firewallPolicy;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1FirewallPolicyAssessment::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1FirewallPolicyAssessment');
