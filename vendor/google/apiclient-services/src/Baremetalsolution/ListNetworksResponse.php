<?php


namespace Google\Service\Baremetalsolution;

class ListNetworksResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $networksType = Network::class;
  protected $networksDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setNetworks($networks)
  {
    $this->networks = $networks;
  }
  
  public function getNetworks()
  {
    return $this->networks;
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


class_alias(ListNetworksResponse::class, 'Google_Service_Baremetalsolution_ListNetworksResponse');
