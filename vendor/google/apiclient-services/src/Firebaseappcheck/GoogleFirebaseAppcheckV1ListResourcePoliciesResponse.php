<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1ListResourcePoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'resourcePolicies';
  
  public $nextPageToken;
  protected $resourcePoliciesType = GoogleFirebaseAppcheckV1ResourcePolicy::class;
  protected $resourcePoliciesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResourcePolicies($resourcePolicies)
  {
    $this->resourcePolicies = $resourcePolicies;
  }
  
  public function getResourcePolicies()
  {
    return $this->resourcePolicies;
  }
}


class_alias(GoogleFirebaseAppcheckV1ListResourcePoliciesResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1ListResourcePoliciesResponse');
