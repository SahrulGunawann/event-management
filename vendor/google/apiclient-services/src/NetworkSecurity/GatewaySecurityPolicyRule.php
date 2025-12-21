<?php


namespace Google\Service\NetworkSecurity;

class GatewaySecurityPolicyRule extends \Google\Model
{
  
  public const BASIC_PROFILE_BASIC_PROFILE_UNSPECIFIED = 'BASIC_PROFILE_UNSPECIFIED';
  
  public const BASIC_PROFILE_ALLOW = 'ALLOW';
  
  public const BASIC_PROFILE_DENY = 'DENY';
  
  public $applicationMatcher;
  
  public $basicProfile;
  
  public $createTime;
  
  public $description;
  
  public $enabled;
  
  public $name;
  
  public $priority;
  
  public $sessionMatcher;
  
  public $tlsInspectionEnabled;
  
  public $updateTime;

  
  public function setApplicationMatcher($applicationMatcher)
  {
    $this->applicationMatcher = $applicationMatcher;
  }
  
  public function getApplicationMatcher()
  {
    return $this->applicationMatcher;
  }
  
  public function setBasicProfile($basicProfile)
  {
    $this->basicProfile = $basicProfile;
  }
  
  public function getBasicProfile()
  {
    return $this->basicProfile;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setSessionMatcher($sessionMatcher)
  {
    $this->sessionMatcher = $sessionMatcher;
  }
  
  public function getSessionMatcher()
  {
    return $this->sessionMatcher;
  }
  
  public function setTlsInspectionEnabled($tlsInspectionEnabled)
  {
    $this->tlsInspectionEnabled = $tlsInspectionEnabled;
  }
  
  public function getTlsInspectionEnabled()
  {
    return $this->tlsInspectionEnabled;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GatewaySecurityPolicyRule::class, 'Google_Service_NetworkSecurity_GatewaySecurityPolicyRule');
