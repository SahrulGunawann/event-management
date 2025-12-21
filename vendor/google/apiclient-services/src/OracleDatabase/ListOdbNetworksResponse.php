<?php


namespace Google\Service\OracleDatabase;

class ListOdbNetworksResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $odbNetworksType = OdbNetwork::class;
  protected $odbNetworksDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOdbNetworks($odbNetworks)
  {
    $this->odbNetworks = $odbNetworks;
  }
  
  public function getOdbNetworks()
  {
    return $this->odbNetworks;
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


class_alias(ListOdbNetworksResponse::class, 'Google_Service_OracleDatabase_ListOdbNetworksResponse');
