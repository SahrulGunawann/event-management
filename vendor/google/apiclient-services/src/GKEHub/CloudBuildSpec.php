<?php


namespace Google\Service\GKEHub;

class CloudBuildSpec extends \Google\Model
{
  
  public const SECURITY_POLICY_SECURITY_POLICY_UNSPECIFIED = 'SECURITY_POLICY_UNSPECIFIED';
  
  public const SECURITY_POLICY_NON_PRIVILEGED = 'NON_PRIVILEGED';
  
  public const SECURITY_POLICY_PRIVILEGED = 'PRIVILEGED';
  
  public $securityPolicy;
  
  public $version;

  
  public function setSecurityPolicy($securityPolicy)
  {
    $this->securityPolicy = $securityPolicy;
  }
  
  public function getSecurityPolicy()
  {
    return $this->securityPolicy;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(CloudBuildSpec::class, 'Google_Service_GKEHub_CloudBuildSpec');
