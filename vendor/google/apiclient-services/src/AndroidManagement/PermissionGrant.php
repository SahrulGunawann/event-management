<?php


namespace Google\Service\AndroidManagement;

class PermissionGrant extends \Google\Model
{
  
  public const POLICY_PERMISSION_POLICY_UNSPECIFIED = 'PERMISSION_POLICY_UNSPECIFIED';
  
  public const POLICY_PROMPT = 'PROMPT';
  
  public const POLICY_GRANT = 'GRANT';
  
  public const POLICY_DENY = 'DENY';
  
  public $permission;
  
  public $policy;

  
  public function setPermission($permission)
  {
    $this->permission = $permission;
  }
  
  public function getPermission()
  {
    return $this->permission;
  }
  
  public function setPolicy($policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
}


class_alias(PermissionGrant::class, 'Google_Service_AndroidManagement_PermissionGrant');
