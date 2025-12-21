<?php


namespace Google\Service\NetworkServices;

class ListGrpcRoutesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $grpcRoutesType = GrpcRoute::class;
  protected $grpcRoutesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setGrpcRoutes($grpcRoutes)
  {
    $this->grpcRoutes = $grpcRoutes;
  }
  
  public function getGrpcRoutes()
  {
    return $this->grpcRoutes;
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


class_alias(ListGrpcRoutesResponse::class, 'Google_Service_NetworkServices_ListGrpcRoutesResponse');
