<?php


namespace Google\Service\AndroidEnterprise;

class Permission extends \Google\Model
{
  
  public $description;
  
  public $name;
  
  public $permissionId;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPermissionId($permissionId)
  {
    $this->permissionId = $permissionId;
  }
  
  public function getPermissionId()
  {
    return $this->permissionId;
  }
}


class_alias(Permission::class, 'Google_Service_AndroidEnterprise_Permission');
