<?php


namespace Google\Service\NetworkServices;

class ListGatewayRouteViewsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $gatewayRouteViewsType = GatewayRouteView::class;
  protected $gatewayRouteViewsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setGatewayRouteViews($gatewayRouteViews)
  {
    $this->gatewayRouteViews = $gatewayRouteViews;
  }
  
  public function getGatewayRouteViews()
  {
    return $this->gatewayRouteViews;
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


class_alias(ListGatewayRouteViewsResponse::class, 'Google_Service_NetworkServices_ListGatewayRouteViewsResponse');
