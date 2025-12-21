<?php


namespace Google\Service\Container;

class ListUsableSubnetworksResponse extends \Google\Collection
{
  protected $collection_key = 'subnetworks';
  
  public $nextPageToken;
  protected $subnetworksType = UsableSubnetwork::class;
  protected $subnetworksDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSubnetworks($subnetworks)
  {
    $this->subnetworks = $subnetworks;
  }
  
  public function getSubnetworks()
  {
    return $this->subnetworks;
  }
}


class_alias(ListUsableSubnetworksResponse::class, 'Google_Service_Container_ListUsableSubnetworksResponse');
