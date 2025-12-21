<?php


namespace Google\Service\VMwareEngine;

class ListExternalAddressesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $externalAddressesType = ExternalAddress::class;
  protected $externalAddressesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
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
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListExternalAddressesResponse::class, 'Google_Service_VMwareEngine_ListExternalAddressesResponse');
