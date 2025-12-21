<?php


namespace Google\Service\Adsense;

class ListChildAccountsResponse extends \Google\Collection
{
  protected $collection_key = 'accounts';
  protected $accountsType = Account::class;
  protected $accountsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAccounts($accounts)
  {
    $this->accounts = $accounts;
  }
  
  public function getAccounts()
  {
    return $this->accounts;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListChildAccountsResponse::class, 'Google_Service_Adsense_ListChildAccountsResponse');
