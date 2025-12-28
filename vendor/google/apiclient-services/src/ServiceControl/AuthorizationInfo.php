<?php


namespace Google\Service\ServiceControl;

class AuthorizationInfo extends \Google\Model
{
  
  public const PERMISSION_TYPE_PERMISSION_TYPE_UNSPECIFIED = 'PERMISSION_TYPE_UNSPECIFIED';
  
  public const PERMISSION_TYPE_ADMIN_READ = 'ADMIN_READ';
  
  public const PERMISSION_TYPE_ADMIN_WRITE = 'ADMIN_WRITE';
  
  public const PERMISSION_TYPE_DATA_READ = 'DATA_READ';
  
  public const PERMISSION_TYPE_DATA_WRITE = 'DATA_WRITE';
  
  public $granted;
  
  public $permission;
  
  public $permissionType;
  
  public $resource;
  protected $resourceAttributesType = ServicecontrolResource::class;
  protected $resourceAttributesDataType = '';

  
  public function setGranted($granted)
  {
    $this->granted = $granted;
  }
  
  public function getGranted()
  {
    return $this->granted;
  }
  
  public function setPermission($permission)
  {
    $this->permission = $permission;
  }
  
  public function getPermission()
  {
    return $this->permission;
  }
  
  public function setPermissionType($permissionType)
  {
    $this->permissionType = $permissionType;
  }
  
  public function getPermissionType()
  {
    return $this->permissionType;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setResourceAttributes(ServicecontrolResource $resourceAttributes)
  {
    $this->resourceAttributes = $resourceAttributes;
  }
  
  public function getResourceAttributes()
  {
    return $this->resourceAttributes;
  }
}


class_alias(AuthorizationInfo::class, 'Google_Service_ServiceControl_AuthorizationInfo');
