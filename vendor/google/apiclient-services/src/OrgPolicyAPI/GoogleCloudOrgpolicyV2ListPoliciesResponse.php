<?php


namespace Google\Service\OrgPolicyAPI;

class GoogleCloudOrgpolicyV2ListPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'policies';
  
  public $nextPageToken;
  protected $policiesType = GoogleCloudOrgpolicyV2Policy::class;
  protected $policiesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPolicies($policies)
  {
    $this->policies = $policies;
  }
  
  public function getPolicies()
  {
    return $this->policies;
  }
}


class_alias(GoogleCloudOrgpolicyV2ListPoliciesResponse::class, 'Google_Service_OrgPolicyAPI_GoogleCloudOrgpolicyV2ListPoliciesResponse');
