<?php


namespace Google\Service\Iam;

class GoogleIamV2ListPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'policies';
  
  public $nextPageToken;
  protected $policiesType = GoogleIamV2Policy::class;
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


class_alias(GoogleIamV2ListPoliciesResponse::class, 'Google_Service_Iam_GoogleIamV2ListPoliciesResponse');
