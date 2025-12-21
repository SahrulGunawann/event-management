<?php


namespace Google\Service\GKEHub;

class ListBoundMembershipsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $membershipsType = Membership::class;
  protected $membershipsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setMemberships($memberships)
  {
    $this->memberships = $memberships;
  }
  
  public function getMemberships()
  {
    return $this->memberships;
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


class_alias(ListBoundMembershipsResponse::class, 'Google_Service_GKEHub_ListBoundMembershipsResponse');
