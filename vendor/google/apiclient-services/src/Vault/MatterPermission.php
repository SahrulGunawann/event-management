<?php


namespace Google\Service\Vault;

class MatterPermission extends \Google\Model
{
  
  public const ROLE_ROLE_UNSPECIFIED = 'ROLE_UNSPECIFIED';
  
  public const ROLE_COLLABORATOR = 'COLLABORATOR';
  
  public const ROLE_OWNER = 'OWNER';
  
  public $accountId;
  
  public $role;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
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


class_alias(MatterPermission::class, 'Google_Service_Vault_MatterPermission');
