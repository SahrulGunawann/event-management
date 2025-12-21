<?php


namespace Google\Service\CloudIdentity;

class SearchTransitiveMembershipsResponse extends \Google\Collection
{
  protected $collection_key = 'memberships';
  protected $membershipsType = MemberRelation::class;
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


class_alias(SearchTransitiveMembershipsResponse::class, 'Google_Service_CloudIdentity_SearchTransitiveMembershipsResponse');
