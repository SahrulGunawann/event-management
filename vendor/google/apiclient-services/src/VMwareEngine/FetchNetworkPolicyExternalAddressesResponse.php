<?php


namespace Google\Service\VMwareEngine;

class FetchNetworkPolicyExternalAddressesResponse extends \Google\Collection
{
  protected $collection_key = 'externalAddresses';
  protected $externalAddressesType = ExternalAddress::class;
  protected $externalAddressesDataType = 'array';
  
  public $nextPageToken;

  
  public function setExternalAddresses($externalAddresses)
  {
    $this->externalAddresses = $externalAddresses;
  }
  
  public function getExternalAddresses()
  {
    return $this->externalAddresses;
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


class_alias(FetchNetworkPolicyExternalAddressesResponse::class, 'Google_Service_VMwareEngine_FetchNetworkPolicyExternalAddressesResponse');
