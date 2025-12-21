<?php


namespace Google\Service\AndroidProvisioningPartner;

class CustomerListCustomersResponse extends \Google\Collection
{
  protected $collection_key = 'customers';
  protected $customersType = Company::class;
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


class_alias(CustomerListCustomersResponse::class, 'Google_Service_AndroidProvisioningPartner_CustomerListCustomersResponse');
