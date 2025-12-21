<?php


namespace Google\Service\NetworkServices;

class ListMeshRouteViewsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $meshRouteViewsType = MeshRouteView::class;
  protected $meshRouteViewsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setMeshRouteViews($meshRouteViews)
  {
    $this->meshRouteViews = $meshRouteViews;
  }
  
  public function getMeshRouteViews()
  {
    return $this->meshRouteViews;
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


class_alias(ListMeshRouteViewsResponse::class, 'Google_Service_NetworkServices_ListMeshRouteViewsResponse');
