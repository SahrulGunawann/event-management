<?php


namespace Google\Service\CloudControlsPartnerService;

class ListCustomersResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $customersType = Customer::class;
  protected $customersDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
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
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListCustomersResponse::class, 'Google_Service_CloudControlsPartnerService_ListCustomersResponse');
