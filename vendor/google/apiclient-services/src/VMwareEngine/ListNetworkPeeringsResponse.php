<?php


namespace Google\Service\VMwareEngine;

class ListNetworkPeeringsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $networkPeeringsType = NetworkPeering::class;
  protected $networkPeeringsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setNetworkPeerings($networkPeerings)
  {
    $this->networkPeerings = $networkPeerings;
  }
  
  public function getNetworkPeerings()
  {
    return $this->networkPeerings;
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


class_alias(ListNetworkPeeringsResponse::class, 'Google_Service_VMwareEngine_ListNetworkPeeringsResponse');
