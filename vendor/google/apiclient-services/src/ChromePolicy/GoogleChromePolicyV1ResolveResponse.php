<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1ResolveResponse extends \Google\Collection
{
  protected $collection_key = 'resolvedPolicies';
  
  public $nextPageToken;
  protected $resolvedPoliciesType = GoogleChromePolicyV1ResolvedPolicy::class;
  protected $resolvedPoliciesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResolvedPolicies($resolvedPolicies)
  {
    $this->resolvedPolicies = $resolvedPolicies;
  }
  
  public function getResolvedPolicies()
  {
    return $this->resolvedPolicies;
  }
}


class_alias(GoogleChromePolicyV1ResolveResponse::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1ResolveResponse');
