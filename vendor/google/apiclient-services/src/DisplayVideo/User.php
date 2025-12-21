<?php


namespace Google\Service\DisplayVideo;

class User extends \Google\Collection
{
  protected $collection_key = 'assignedUserRoles';
  protected $assignedUserRolesType = AssignedUserRole::class;
  protected $assignedUserRolesDataType = 'array';
  
  public $displayName;
  
  public $email;
  
  public $lastLoginTime;
  
  public $name;
  
  public $userId;

  
  public function setAssignedUserRoles($assignedUserRoles)
  {
    $this->assignedUserRoles = $assignedUserRoles;
  }
  
  public function getAssignedUserRoles()
  {
    return $this->assignedUserRoles;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setLastLoginTime($lastLoginTime)
  {
    $this->lastLoginTime = $lastLoginTime;
  }
  
  public function getLastLoginTime()
  {
    return $this->lastLoginTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(User::class, 'Google_Service_DisplayVideo_User');
