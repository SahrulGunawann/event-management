<?php


namespace Google\Service\AndroidProvisioningPartner;

class ListVendorCustomersResponse extends \Google\Collection
{
  protected $collection_key = 'customers';
  protected $customersType = Company::class;
  protected $customersDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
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
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(ListVendorCustomersResponse::class, 'Google_Service_AndroidProvisioningPartner_ListVendorCustomersResponse');
