<?php


namespace Google\Service\NetworkServices;

class ListLbEdgeExtensionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $lbEdgeExtensionsType = LbEdgeExtension::class;
  protected $lbEdgeExtensionsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setLbEdgeExtensions($lbEdgeExtensions)
  {
    $this->lbEdgeExtensions = $lbEdgeExtensions;
  }
  
  public function getLbEdgeExtensions()
  {
    return $this->lbEdgeExtensions;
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


class_alias(ListLbEdgeExtensionsResponse::class, 'Google_Service_NetworkServices_ListLbEdgeExtensionsResponse');
