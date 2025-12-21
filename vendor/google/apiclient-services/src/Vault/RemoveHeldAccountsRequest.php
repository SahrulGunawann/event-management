<?php


namespace Google\Service\Vault;

class RemoveHeldAccountsRequest extends \Google\Collection
{
  protected $collection_key = 'accountIds';
  
  public $accountIds;

  
  public function setAccountIds($accountIds)
  {
    $this->accountIds = $accountIds;
  }
  
  public function getAccountIds()
  {
    return $this->accountIds;
  }
}


class_alias(RemoveHeldAccountsRequest::class, 'Google_Service_Vault_RemoveHeldAccountsRequest');
