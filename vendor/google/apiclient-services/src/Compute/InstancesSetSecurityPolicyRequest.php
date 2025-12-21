<?php


namespace Google\Service\Compute;

class InstancesSetSecurityPolicyRequest extends \Google\Collection
{
  protected $collection_key = 'networkInterfaces';
  
  public $networkInterfaces;
  
  public $securityPolicy;

  
  public function setNetworkInterfaces($networkInterfaces)
  {
    $this->networkInterfaces = $networkInterfaces;
  }
  
  public function getNetworkInterfaces()
  {
    return $this->networkInterfaces;
  }
  
  public function setSecurityPolicy($securityPolicy)
  {
    $this->securityPolicy = $securityPolicy;
  }
  
  public function getSecurityPolicy()
  {
    return $this->securityPolicy;
  }
}


class_alias(InstancesSetSecurityPolicyRequest::class, 'Google_Service_Compute_InstancesSetSecurityPolicyRequest');
