<?php


namespace Google\Service\AdMob;

class ListPublisherAccountsResponse extends \Google\Collection
{
  protected $collection_key = 'account';
  protected $accountType = PublisherAccount::class;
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


class_alias(ListPublisherAccountsResponse::class, 'Google_Service_AdMob_ListPublisherAccountsResponse');
