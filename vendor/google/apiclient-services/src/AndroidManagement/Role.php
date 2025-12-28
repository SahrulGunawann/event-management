<?php


namespace Google\Service\AndroidManagement;

class Role extends \Google\Model
{
  
  public const ROLE_TYPE_ROLE_TYPE_UNSPECIFIED = 'ROLE_TYPE_UNSPECIFIED';
  
  public const ROLE_TYPE_COMPANION_APP = 'COMPANION_APP';
  
  public const ROLE_TYPE_KIOSK = 'KIOSK';
  
  public const ROLE_TYPE_MOBILE_THREAT_DEFENSE_ENDPOINT_DETECTION_RESPONSE = 'MOBILE_THREAT_DEFENSE_ENDPOINT_DETECTION_RESPONSE';
  
  public const ROLE_TYPE_SYSTEM_HEALTH_MONITORING = 'SYSTEM_HEALTH_MONITORING';
  
  public $roleType;

  
  public function setRoleType($roleType)
  {
    $this->roleType = $roleType;
  }
  
  public function getRoleType()
  {
    return $this->roleType;
  }
}


class_alias(Role::class, 'Google_Service_AndroidManagement_Role');
