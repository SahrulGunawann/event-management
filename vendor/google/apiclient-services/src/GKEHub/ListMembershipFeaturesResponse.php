<?php


namespace Google\Service\GKEHub;

class ListMembershipFeaturesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $membershipFeaturesType = MembershipFeature::class;
  protected $membershipFeaturesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setMembershipFeatures($membershipFeatures)
  {
    $this->membershipFeatures = $membershipFeatures;
  }
  
  public function getMembershipFeatures()
  {
    return $this->membershipFeatures;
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


class_alias(ListMembershipFeaturesResponse::class, 'Google_Service_GKEHub_ListMembershipFeaturesResponse');
