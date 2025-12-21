<?php


namespace Google\Service\GKEHub;

class ListFleetsResponse extends \Google\Collection
{
  protected $collection_key = 'fleets';
  protected $fleetsType = Fleet::class;
  protected $fleetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setFleets($fleets)
  {
    $this->fleets = $fleets;
  }
  
  public function getFleets()
  {
    return $this->fleets;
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


class_alias(ListFleetsResponse::class, 'Google_Service_GKEHub_ListFleetsResponse');
