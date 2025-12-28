<?php


namespace Google\Service\Cloudbilling;

class ListBillingAccountsResponse extends \Google\Collection
{
  protected $collection_key = 'billingAccounts';
  protected $billingAccountsType = BillingAccount::class;
  protected $billingAccountsDataType = 'array';
  
  public $nextPageToken;

  
  public function setBillingAccounts($billingAccounts)
  {
    $this->billingAccounts = $billingAccounts;
  }
  
  public function getBillingAccounts()
  {
    return $this->billingAccounts;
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


class_alias(ListBillingAccountsResponse::class, 'Google_Service_Cloudbilling_ListBillingAccountsResponse');
