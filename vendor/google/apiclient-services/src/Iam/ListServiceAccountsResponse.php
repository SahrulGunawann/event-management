<?php


namespace Google\Service\Iam;

class ListServiceAccountsResponse extends \Google\Collection
{
  protected $collection_key = 'accounts';
  protected $accountsType = ServiceAccount::class;
  protected $accountsDataType = 'array';
  public $accounts;
  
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


class_alias(ListServiceAccountsResponse::class, 'Google_Service_Iam_ListServiceAccountsResponse');
