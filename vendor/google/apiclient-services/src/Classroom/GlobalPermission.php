<?php


namespace Google\Service\Classroom;

class GlobalPermission extends \Google\Model
{
  
  public const PERMISSION_PERMISSION_UNSPECIFIED = 'PERMISSION_UNSPECIFIED';
  
  public const PERMISSION_CREATE_COURSE = 'CREATE_COURSE';
  
  public $permission;

  
  public function setPermission($permission)
  {
    $this->permission = $permission;
  }
  
  public function getPermission()
  {
    return $this->permission;
  }
}


class_alias(GlobalPermission::class, 'Google_Service_Classroom_GlobalPermission');
