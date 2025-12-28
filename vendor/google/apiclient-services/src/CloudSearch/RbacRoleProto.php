<?php


namespace Google\Service\CloudSearch;

class RbacRoleProto extends \Google\Model
{
  
  public $name;
  
  public $objectId;
  
  public $rbacNamespace;
  
  public $rbacRoleName;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setRbacNamespace($rbacNamespace)
  {
    $this->rbacNamespace = $rbacNamespace;
  }
  
  public function getRbacNamespace()
  {
    return $this->rbacNamespace;
  }
  
  public function setRbacRoleName($rbacRoleName)
  {
    $this->rbacRoleName = $rbacRoleName;
  }
  
  public function getRbacRoleName()
  {
    return $this->rbacRoleName;
  }
}


class_alias(RbacRoleProto::class, 'Google_Service_CloudSearch_RbacRoleProto');
