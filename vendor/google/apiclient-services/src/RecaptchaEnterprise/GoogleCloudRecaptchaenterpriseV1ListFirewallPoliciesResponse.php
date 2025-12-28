<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1ListFirewallPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'firewallPolicies';
  protected $firewallPoliciesType = GoogleCloudRecaptchaenterpriseV1FirewallPolicy::class;
  protected $firewallPoliciesDataType = 'array';
  
  public $nextPageToken;

  
  public function setFirewallPolicies($firewallPolicies)
  {
    $this->firewallPolicies = $firewallPolicies;
  }
  
  public function getFirewallPolicies()
  {
    return $this->firewallPolicies;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1ListFirewallPoliciesResponse::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1ListFirewallPoliciesResponse');
