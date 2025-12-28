<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1BatchUpdateResourcePoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'resourcePolicies';
  protected $resourcePoliciesType = GoogleFirebaseAppcheckV1ResourcePolicy::class;
  protected $resourcePoliciesDataType = 'array';

  
  public function setResourcePolicies($resourcePolicies)
  {
    $this->resourcePolicies = $resourcePolicies;
  }
  
  public function getResourcePolicies()
  {
    return $this->resourcePolicies;
  }
}


class_alias(GoogleFirebaseAppcheckV1BatchUpdateResourcePoliciesResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1BatchUpdateResourcePoliciesResponse');
