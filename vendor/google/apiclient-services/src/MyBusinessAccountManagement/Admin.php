<?php


namespace Google\Service\MyBusinessAccountManagement;

class Admin extends \Google\Model
{
  
  public const ROLE_ADMIN_ROLE_UNSPECIFIED = 'ADMIN_ROLE_UNSPECIFIED';
  
  public const ROLE_PRIMARY_OWNER = 'PRIMARY_OWNER';
  
  public const ROLE_OWNER = 'OWNER';
  
  public const ROLE_MANAGER = 'MANAGER';
  
  public const ROLE_SITE_MANAGER = 'SITE_MANAGER';
  
  public $account;
  
  public $admin;
  
  public $name;
  
  public $pendingInvitation;
  
  public $role;

  
  public function setAccount($account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
  
  public function setAdmin($admin)
  {
    $this->admin = $admin;
  }
  
  public function getAdmin()
  {
    return $this->admin;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPendingInvitation($pendingInvitation)
  {
    $this->pendingInvitation = $pendingInvitation;
  }
  
  public function getPendingInvitation()
  {
    return $this->pendingInvitation;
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


class_alias(Admin::class, 'Google_Service_MyBusinessAccountManagement_Admin');
