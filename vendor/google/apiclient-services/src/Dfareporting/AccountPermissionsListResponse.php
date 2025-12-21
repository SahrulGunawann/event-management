<?php


namespace Google\Service\Dfareporting;

class AccountPermissionsListResponse extends \Google\Collection
{
  protected $collection_key = 'accountPermissions';
  protected $accountPermissionsType = AccountPermission::class;
  protected $accountPermissionsDataType = 'array';
  
  public $kind;

  
  public function setAccountPermissions($accountPermissions)
  {
    $this->accountPermissions = $accountPermissions;
  }
  
  public function getAccountPermissions()
  {
    return $this->accountPermissions;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(AccountPermissionsListResponse::class, 'Google_Service_Dfareporting_AccountPermissionsListResponse');
