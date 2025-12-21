<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaListAccountsResponse extends \Google\Collection
{
  protected $collection_key = 'accounts';
  protected $accountsType = GoogleAnalyticsAdminV1betaAccount::class;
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


class_alias(GoogleAnalyticsAdminV1betaListAccountsResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaListAccountsResponse');
