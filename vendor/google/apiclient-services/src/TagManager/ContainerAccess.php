<?php


namespace Google\Service\TagManager;

class ContainerAccess extends \Google\Model
{
  public const PERMISSION_containerPermissionUnspecified = 'containerPermissionUnspecified';
  public const PERMISSION_noAccess = 'noAccess';
  public const PERMISSION_read = 'read';
  public const PERMISSION_edit = 'edit';
  public const PERMISSION_approve = 'approve';
  public const PERMISSION_publish = 'publish';
  
  public $containerId;
  
  public $permission;

  
  public function setContainerId($containerId)
  {
    $this->containerId = $containerId;
  }
  
  public function getContainerId()
  {
    return $this->containerId;
  }
  
  public function setPermission($permission)
  {
    $this->permission = $permission;
  }
  
  public function getPermission()
  {
    return $this->permission;
  }
}


class_alias(ContainerAccess::class, 'Google_Service_TagManager_ContainerAccess');
