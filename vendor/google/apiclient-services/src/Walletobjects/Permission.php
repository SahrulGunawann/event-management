<?php


namespace Google\Service\Walletobjects;

class Permission extends \Google\Model
{
  public const ROLE_ROLE_UNSPECIFIED = 'ROLE_UNSPECIFIED';
  public const ROLE_OWNER = 'OWNER';
  
  public const ROLE_owner = 'owner';
  public const ROLE_READER = 'READER';
  
  public const ROLE_reader = 'reader';
  public const ROLE_WRITER = 'WRITER';
  
  public const ROLE_writer = 'writer';
  
  public $emailAddress;
  
  public $role;

  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
}


class_alias(Permission::class, 'Google_Service_Walletobjects_Permission');
