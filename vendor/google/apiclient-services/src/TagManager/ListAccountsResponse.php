<?php


namespace Google\Service\TagManager;

class ListAccountsResponse extends \Google\Collection
{
  protected $collection_key = 'account';
  protected $accountType = Account::class;
  protected $accountDataType = 'array';
  
  public $nextPageToken;

  
  public function setAccount($account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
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


class_alias(ListAccountsResponse::class, 'Google_Service_TagManager_ListAccountsResponse');
