<?php


namespace Google\Service\PostmasterTools;

class Domain extends \Google\Model
{
  
  public const PERMISSION_PERMISSION_UNSPECIFIED = 'PERMISSION_UNSPECIFIED';
  
  public const PERMISSION_OWNER = 'OWNER';
  
  public const PERMISSION_READER = 'READER';
  
  public const PERMISSION_NONE = 'NONE';
  
  public $createTime;
  
  public $name;
  
  public $permission;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(Domain::class, 'Google_Service_PostmasterTools_Domain');
