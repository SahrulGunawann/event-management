<?php


namespace Google\Service\Dfareporting;

class AccountPermissionGroupsListResponse extends \Google\Collection
{
  protected $collection_key = 'accountPermissionGroups';
  protected $accountPermissionGroupsType = AccountPermissionGroup::class;
  protected $accountPermissionGroupsDataType = 'array';
  
  public $kind;

  
  public function setAccountPermissionGroups($accountPermissionGroups)
  {
    $this->accountPermissionGroups = $accountPermissionGroups;
  }
  
  public function getAccountPermissionGroups()
  {
    return $this->accountPermissionGroups;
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


class_alias(AccountPermissionGroupsListResponse::class, 'Google_Service_Dfareporting_AccountPermissionGroupsListResponse');
