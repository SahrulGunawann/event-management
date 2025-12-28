<?php


namespace Google\Service\Compute;

class BackendBucketCdnPolicyCacheKeyPolicy extends \Google\Collection
{
  protected $collection_key = 'queryStringWhitelist';
  
  public $includeHttpHeaders;
  
  public $queryStringWhitelist;

  
  public function setIncludeHttpHeaders($includeHttpHeaders)
  {
    $this->includeHttpHeaders = $includeHttpHeaders;
  }
  
  public function getIncludeHttpHeaders()
  {
    return $this->includeHttpHeaders;
  }
  
  public function setQueryStringWhitelist($queryStringWhitelist)
  {
    $this->queryStringWhitelist = $queryStringWhitelist;
  }
  
  public function getQueryStringWhitelist()
  {
    return $this->queryStringWhitelist;
  }
}


class_alias(BackendBucketCdnPolicyCacheKeyPolicy::class, 'Google_Service_Compute_BackendBucketCdnPolicyCacheKeyPolicy');
