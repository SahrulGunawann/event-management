<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListNatAddressesResponse extends \Google\Collection
{
  protected $collection_key = 'natAddresses';
  protected $natAddressesType = GoogleCloudApigeeV1NatAddress::class;
  protected $natAddressesDataType = 'array';
  
  public $nextPageToken;

  
  public function setNatAddresses($natAddresses)
  {
    $this->natAddresses = $natAddresses;
  }
  
  public function getNatAddresses()
  {
    return $this->natAddresses;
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


class_alias(GoogleCloudApigeeV1ListNatAddressesResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListNatAddressesResponse');
