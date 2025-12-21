<?php


namespace Google\Service\SASPortalTesting;

class SasPortalListCustomersResponse extends \Google\Collection
{
  protected $collection_key = 'customers';
  protected $customersType = SasPortalCustomer::class;
  protected $customersDataType = 'array';
  
  public $nextPageToken;

  
  public function setCustomers($customers)
  {
    $this->customers = $customers;
  }
  
  public function getCustomers()
  {
    return $this->customers;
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


class_alias(SasPortalListCustomersResponse::class, 'Google_Service_SASPortalTesting_SasPortalListCustomersResponse');
