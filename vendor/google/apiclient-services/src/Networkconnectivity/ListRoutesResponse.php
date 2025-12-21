<?php


namespace Google\Service\Networkconnectivity;

class ListRoutesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $routesType = Route::class;
  protected $routesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRoutes($routes)
  {
    $this->routes = $routes;
  }
  
  public function getRoutes()
  {
    return $this->routes;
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


class_alias(ListRoutesResponse::class, 'Google_Service_Networkconnectivity_ListRoutesResponse');
