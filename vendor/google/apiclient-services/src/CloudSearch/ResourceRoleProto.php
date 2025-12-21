<?php


namespace Google\Service\CloudSearch;

class ResourceRoleProto extends \Google\Model
{
  
  public $applicationId;
  
  public $objectId;
  
  public $objectPart;
  
  public $roleId;

  
  public function setApplicationId($applicationId)
  {
    $this->applicationId = $applicationId;
  }
  
  public function getApplicationId()
  {
    return $this->applicationId;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setObjectPart($objectPart)
  {
    $this->objectPart = $objectPart;
  }
  
  public function getObjectPart()
  {
    return $this->objectPart;
  }
  
  public function setRoleId($roleId)
  {
    $this->roleId = $roleId;
  }
  
  public function getRoleId()
  {
    return $this->roleId;
  }
}


class_alias(ResourceRoleProto::class, 'Google_Service_CloudSearch_ResourceRoleProto');
