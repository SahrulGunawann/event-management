<?php


namespace Google\Service\GKEHub;

class ListMembershipBindingsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $membershipBindingsType = MembershipBinding::class;
  protected $membershipBindingsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setMembershipBindings($membershipBindings)
  {
    $this->membershipBindings = $membershipBindings;
  }
  
  public function getMembershipBindings()
  {
    return $this->membershipBindings;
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


class_alias(ListMembershipBindingsResponse::class, 'Google_Service_GKEHub_ListMembershipBindingsResponse');
