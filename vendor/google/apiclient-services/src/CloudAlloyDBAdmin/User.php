<?php


namespace Google\Service\CloudAlloyDBAdmin;

class User extends \Google\Collection
{
  
  public const USER_TYPE_USER_TYPE_UNSPECIFIED = 'USER_TYPE_UNSPECIFIED';
  
  public const USER_TYPE_ALLOYDB_BUILT_IN = 'ALLOYDB_BUILT_IN';
  
  public const USER_TYPE_ALLOYDB_IAM_USER = 'ALLOYDB_IAM_USER';
  protected $collection_key = 'databaseRoles';
  
  public $databaseRoles;
  
  public $keepExtraRoles;
  
  public $name;
  
  public $password;
  
  public $userType;

  
  public function setDatabaseRoles($databaseRoles)
  {
    $this->databaseRoles = $databaseRoles;
  }
  
  public function getDatabaseRoles()
  {
    return $this->databaseRoles;
  }
  
  public function setKeepExtraRoles($keepExtraRoles)
  {
    $this->keepExtraRoles = $keepExtraRoles;
  }
  
  public function getKeepExtraRoles()
  {
    return $this->keepExtraRoles;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setUserType($userType)
  {
    $this->userType = $userType;
  }
  
  public function getUserType()
  {
    return $this->userType;
  }
}


class_alias(User::class, 'Google_Service_CloudAlloyDBAdmin_User');
