<?php


namespace Google\Service\OrgPolicyAPI;

class GoogleCloudOrgpolicyV2ListConstraintsResponse extends \Google\Collection
{
  protected $collection_key = 'constraints';
  protected $constraintsType = GoogleCloudOrgpolicyV2Constraint::class;
  protected $constraintsDataType = 'array';
  
  public $nextPageToken;

  
  public function setConstraints($constraints)
  {
    $this->constraints = $constraints;
  }
  
  public function getConstraints()
  {
    return $this->constraints;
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


class_alias(GoogleCloudOrgpolicyV2ListConstraintsResponse::class, 'Google_Service_OrgPolicyAPI_GoogleCloudOrgpolicyV2ListConstraintsResponse');
