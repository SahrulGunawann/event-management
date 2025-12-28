<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListCustomersResponse extends \Google\Collection
{
  protected $collection_key = 'customers';
  protected $customersType = GoogleCloudChannelV1Customer::class;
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


class_alias(GoogleCloudChannelV1ListCustomersResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListCustomersResponse');
