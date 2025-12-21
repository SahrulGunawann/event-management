<?php


namespace Google\Service\VMwareEngine;

class ListVmwareEngineNetworksResponse extends \Google\Collection
{
  protected $collection_key = 'vmwareEngineNetworks';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $vmwareEngineNetworksType = VmwareEngineNetwork::class;
  protected $vmwareEngineNetworksDataType = 'array';

  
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
  
  public function setVmwareEngineNetworks($vmwareEngineNetworks)
  {
    $this->vmwareEngineNetworks = $vmwareEngineNetworks;
  }
  
  public function getVmwareEngineNetworks()
  {
    return $this->vmwareEngineNetworks;
  }
}


class_alias(ListVmwareEngineNetworksResponse::class, 'Google_Service_VMwareEngine_ListVmwareEngineNetworksResponse');
