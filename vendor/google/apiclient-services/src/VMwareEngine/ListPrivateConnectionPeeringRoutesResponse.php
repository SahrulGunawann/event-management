<?php


namespace Google\Service\VMwareEngine;

class ListPrivateConnectionPeeringRoutesResponse extends \Google\Collection
{
  protected $collection_key = 'peeringRoutes';
  
  public $nextPageToken;
  protected $peeringRoutesType = PeeringRoute::class;
  protected $peeringRoutesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPeeringRoutes($peeringRoutes)
  {
    $this->peeringRoutes = $peeringRoutes;
  }
  
  public function getPeeringRoutes()
  {
    return $this->peeringRoutes;
  }
}


class_alias(ListPrivateConnectionPeeringRoutesResponse::class, 'Google_Service_VMwareEngine_ListPrivateConnectionPeeringRoutesResponse');
