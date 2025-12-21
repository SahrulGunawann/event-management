<?php


namespace Google\Service\BinaryAuthorization;

class ListPlatformPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'platformPolicies';
  
  public $nextPageToken;
  protected $platformPoliciesType = PlatformPolicy::class;
  protected $platformPoliciesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPlatformPolicies($platformPolicies)
  {
    $this->platformPolicies = $platformPolicies;
  }
  
  public function getPlatformPolicies()
  {
    return $this->platformPolicies;
  }
}


class_alias(ListPlatformPoliciesResponse::class, 'Google_Service_BinaryAuthorization_ListPlatformPoliciesResponse');
