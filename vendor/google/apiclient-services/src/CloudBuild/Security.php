<?php


namespace Google\Service\CloudBuild;

class Security extends \Google\Model
{
  
  public const PRIVILEGE_MODE_PRIVILEGE_MODE_UNSPECIFIED = 'PRIVILEGE_MODE_UNSPECIFIED';
  
  public const PRIVILEGE_MODE_PRIVILEGED = 'PRIVILEGED';
  
  public const PRIVILEGE_MODE_UNPRIVILEGED = 'UNPRIVILEGED';
  
  public $privilegeMode;
  
  public $serviceAccount;

  
  public function setPrivilegeMode($privilegeMode)
  {
    $this->privilegeMode = $privilegeMode;
  }
  
  public function getPrivilegeMode()
  {
    return $this->privilegeMode;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
}


class_alias(Security::class, 'Google_Service_CloudBuild_Security');
