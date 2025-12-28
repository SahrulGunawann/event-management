<?php


namespace Google\Service\AndroidManagement;

class ApplicationPermission extends \Google\Model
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


class_alias(ApplicationPermission::class, 'Google_Service_AndroidManagement_ApplicationPermission');
