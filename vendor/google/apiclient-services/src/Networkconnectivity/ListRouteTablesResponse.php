<?php


namespace Google\Service\Networkconnectivity;

class ListRouteTablesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $routeTablesType = RouteTable::class;
  protected $routeTablesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRouteTables($routeTables)
  {
    $this->routeTables = $routeTables;
  }
  
  public function getRouteTables()
  {
    return $this->routeTables;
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


class_alias(ListRouteTablesResponse::class, 'Google_Service_Networkconnectivity_ListRouteTablesResponse');
