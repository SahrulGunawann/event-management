<?php


namespace Google\Service\MyBusinessAccountManagement;

class Account extends \Google\Model
{
  
  public const PERMISSION_LEVEL_PERMISSION_LEVEL_UNSPECIFIED = 'PERMISSION_LEVEL_UNSPECIFIED';
  
  public const PERMISSION_LEVEL_OWNER_LEVEL = 'OWNER_LEVEL';
  
  public const PERMISSION_LEVEL_MEMBER_LEVEL = 'MEMBER_LEVEL';
  
  public const ROLE_ACCOUNT_ROLE_UNSPECIFIED = 'ACCOUNT_ROLE_UNSPECIFIED';
  
  public const ROLE_PRIMARY_OWNER = 'PRIMARY_OWNER';
  
  public const ROLE_OWNER = 'OWNER';
  
  public const ROLE_MANAGER = 'MANAGER';
  
  public const ROLE_SITE_MANAGER = 'SITE_MANAGER';
  
  public const TYPE_ACCOUNT_TYPE_UNSPECIFIED = 'ACCOUNT_TYPE_UNSPECIFIED';
  
  public const TYPE_PERSONAL = 'PERSONAL';
  
  public const TYPE_LOCATION_GROUP = 'LOCATION_GROUP';
  
  public const TYPE_USER_GROUP = 'USER_GROUP';
  
  public const TYPE_ORGANIZATION = 'ORGANIZATION';
  
  public const VERIFICATION_STATE_VERIFICATION_STATE_UNSPECIFIED = 'VERIFICATION_STATE_UNSPECIFIED';
  
  public const VERIFICATION_STATE_VERIFIED = 'VERIFIED';
  
  public const VERIFICATION_STATE_UNVERIFIED = 'UNVERIFIED';
  
  public const VERIFICATION_STATE_VERIFICATION_REQUESTED = 'VERIFICATION_REQUESTED';
  
  public const VETTED_STATE_VETTED_STATE_UNSPECIFIED = 'VETTED_STATE_UNSPECIFIED';
  
  public const VETTED_STATE_NOT_VETTED = 'NOT_VETTED';
  
  public const VETTED_STATE_VETTED = 'VETTED';
  
  public const VETTED_STATE_INVALID = 'INVALID';
  
  public $accountName;
  
  public $accountNumber;
  
  public $name;
  protected $organizationInfoType = OrganizationInfo::class;
  protected $organizationInfoDataType = '';
  
  public $permissionLevel;
  
  public $primaryOwner;
  
  public $role;
  
  public $type;
  
  public $verificationState;
  
  public $vettedState;

  
  public function setAccountName($accountName)
  {
    $this->accountName = $accountName;
  }
  
  public function getAccountName()
  {
    return $this->accountName;
  }
  
  public function setAccountNumber($accountNumber)
  {
    $this->accountNumber = $accountNumber;
  }
  
  public function getAccountNumber()
  {
    return $this->accountNumber;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrganizationInfo(OrganizationInfo $organizationInfo)
  {
    $this->organizationInfo = $organizationInfo;
  }
  
  public function getOrganizationInfo()
  {
    return $this->organizationInfo;
  }
  
  public function setPermissionLevel($permissionLevel)
  {
    $this->permissionLevel = $permissionLevel;
  }
  
  public function getPermissionLevel()
  {
    return $this->permissionLevel;
  }
  
  public function setPrimaryOwner($primaryOwner)
  {
    $this->primaryOwner = $primaryOwner;
  }
  
  public function getPrimaryOwner()
  {
    return $this->primaryOwner;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVerificationState($verificationState)
  {
    $this->verificationState = $verificationState;
  }
  
  public function getVerificationState()
  {
    return $this->verificationState;
  }
  
  public function setVettedState($vettedState)
  {
    $this->vettedState = $vettedState;
  }
  
  public function getVettedState()
  {
    return $this->vettedState;
  }
}


class_alias(Account::class, 'Google_Service_MyBusinessAccountManagement_Account');
