<?php


namespace Google\Service\OrgPolicyAPI;

class GoogleCloudOrgpolicyV2ListCustomConstraintsResponse extends \Google\Collection
{
  protected $collection_key = 'customConstraints';
  protected $customConstraintsType = GoogleCloudOrgpolicyV2CustomConstraint::class;
  protected $customConstraintsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCustomConstraints($customConstraints)
  {
    $this->customConstraints = $customConstraints;
  }
  
  public function getCustomConstraints()
  {
    return $this->customConstraints;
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


class_alias(GoogleCloudOrgpolicyV2ListCustomConstraintsResponse::class, 'Google_Service_OrgPolicyAPI_GoogleCloudOrgpolicyV2ListCustomConstraintsResponse');
