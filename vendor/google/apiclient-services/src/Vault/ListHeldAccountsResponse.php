<?php


namespace Google\Service\Vault;

class ListHeldAccountsResponse extends \Google\Collection
{
  protected $collection_key = 'accounts';
  protected $accountsType = HeldAccount::class;
  protected $accountsDataType = 'array';

  
  public function setAccounts($accounts)
  {
    $this->accounts = $accounts;
  }
  
  public function getAccounts()
  {
    return $this->accounts;
  }
}


class_alias(ListHeldAccountsResponse::class, 'Google_Service_Vault_ListHeldAccountsResponse');
