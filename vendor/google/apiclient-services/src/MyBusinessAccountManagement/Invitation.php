<?php


namespace Google\Service\MyBusinessAccountManagement;

class Invitation extends \Google\Model
{
  
  public const ROLE_ADMIN_ROLE_UNSPECIFIED = 'ADMIN_ROLE_UNSPECIFIED';
  
  public const ROLE_PRIMARY_OWNER = 'PRIMARY_OWNER';
  
  public const ROLE_OWNER = 'OWNER';
  
  public const ROLE_MANAGER = 'MANAGER';
  
  public const ROLE_SITE_MANAGER = 'SITE_MANAGER';
  
  public const TARGET_TYPE_TARGET_TYPE_UNSPECIFIED = 'TARGET_TYPE_UNSPECIFIED';
  
  public const TARGET_TYPE_ACCOUNTS_ONLY = 'ACCOUNTS_ONLY';
  
  public const TARGET_TYPE_LOCATIONS_ONLY = 'LOCATIONS_ONLY';
  
  public $name;
  
  public $role;
  protected $targetAccountType = Account::class;
  protected $targetAccountDataType = '';
  protected $targetLocationType = TargetLocation::class;
  protected $targetLocationDataType = '';
  
  public $targetType;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setTargetAccount(Account $targetAccount)
  {
    $this->targetAccount = $targetAccount;
  }
  
  public function getTargetAccount()
  {
    return $this->targetAccount;
  }
  
  public function setTargetLocation(TargetLocation $targetLocation)
  {
    $this->targetLocation = $targetLocation;
  }
  
  public function getTargetLocation()
  {
    return $this->targetLocation;
  }
  
  public function setTargetType($targetType)
  {
    $this->targetType = $targetType;
  }
  
  public function getTargetType()
  {
    return $this->targetType;
  }
}


class_alias(Invitation::class, 'Google_Service_MyBusinessAccountManagement_Invitation');
