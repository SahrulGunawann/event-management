<?php


namespace Google\Service\NetworkServices;

class ListLbRouteExtensionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $lbRouteExtensionsType = LbRouteExtension::class;
  protected $lbRouteExtensionsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setLbRouteExtensions($lbRouteExtensions)
  {
    $this->lbRouteExtensions = $lbRouteExtensions;
  }
  
  public function getLbRouteExtensions()
  {
    return $this->lbRouteExtensions;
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


class_alias(ListLbRouteExtensionsResponse::class, 'Google_Service_NetworkServices_ListLbRouteExtensionsResponse');
