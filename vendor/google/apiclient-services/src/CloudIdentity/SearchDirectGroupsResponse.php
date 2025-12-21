<?php


namespace Google\Service\CloudIdentity;

class SearchDirectGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'memberships';
  protected $membershipsType = MembershipRelation::class;
  protected $membershipsDataType = 'array';
  
  public $nextPageToken;

  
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
}


class_alias(SearchDirectGroupsResponse::class, 'Google_Service_CloudIdentity_SearchDirectGroupsResponse');
