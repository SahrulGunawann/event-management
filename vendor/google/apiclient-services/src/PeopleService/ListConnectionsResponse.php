<?php


namespace Google\Service\PeopleService;

class ListConnectionsResponse extends \Google\Collection
{
  protected $collection_key = 'connections';
  protected $connectionsType = Person::class;
  protected $connectionsDataType = 'array';
  
  public $nextPageToken;
  
  public $nextSyncToken;
  
  public $totalItems;
  
  public $totalPeople;

  
  public function setConnections($connections)
  {
    $this->connections = $connections;
  }
  
  public function getConnections()
  {
    return $this->connections;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNextSyncToken($nextSyncToken)
  {
    $this->nextSyncToken = $nextSyncToken;
  }
  
  public function getNextSyncToken()
  {
    return $this->nextSyncToken;
  }
  
  public function setTotalItems($totalItems)
  {
    $this->totalItems = $totalItems;
  }
  
  public function getTotalItems()
  {
    return $this->totalItems;
  }
  
  public function setTotalPeople($totalPeople)
  {
    $this->totalPeople = $totalPeople;
  }
  
  public function getTotalPeople()
  {
    return $this->totalPeople;
  }
}


class_alias(ListConnectionsResponse::class, 'Google_Service_PeopleService_ListConnectionsResponse');
