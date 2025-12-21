<?php


namespace Google\Service\Compute;

class BackendBucketCdnPolicy extends \Google\Collection
{
  
  public const CACHE_MODE_CACHE_ALL_STATIC = 'CACHE_ALL_STATIC';
  
  public const CACHE_MODE_FORCE_CACHE_ALL = 'FORCE_CACHE_ALL';
  public const CACHE_MODE_INVALID_CACHE_MODE = 'INVALID_CACHE_MODE';
  
  public const CACHE_MODE_USE_ORIGIN_HEADERS = 'USE_ORIGIN_HEADERS';
  protected $collection_key = 'signedUrlKeyNames';
  protected $bypassCacheOnRequestHeadersType = BackendBucketCdnPolicyBypassCacheOnRequestHeader::class;
  protected $bypassCacheOnRequestHeadersDataType = 'array';
  protected $cacheKeyPolicyType = BackendBucketCdnPolicyCacheKeyPolicy::class;
  protected $cacheKeyPolicyDataType = '';
  
  public $cacheMode;
  
  public $clientTtl;
  
  public $defaultTtl;
  
  public $maxTtl;
  
  public $negativeCaching;
  protected $negativeCachingPolicyType = BackendBucketCdnPolicyNegativeCachingPolicy::class;
  protected $negativeCachingPolicyDataType = 'array';
  
  public $requestCoalescing;
  
  public $serveWhileStale;
  
  public $signedUrlCacheMaxAgeSec;
  
  public $signedUrlKeyNames;

  
  public function setBypassCacheOnRequestHeaders($bypassCacheOnRequestHeaders)
  {
    $this->bypassCacheOnRequestHeaders = $bypassCacheOnRequestHeaders;
  }
  
  public function getBypassCacheOnRequestHeaders()
  {
    return $this->bypassCacheOnRequestHeaders;
  }
  
  public function setCacheKeyPolicy(BackendBucketCdnPolicyCacheKeyPolicy $cacheKeyPolicy)
  {
    $this->cacheKeyPolicy = $cacheKeyPolicy;
  }
  
  public function getCacheKeyPolicy()
  {
    return $this->cacheKeyPolicy;
  }
  
  public function setCacheMode($cacheMode)
  {
    $this->cacheMode = $cacheMode;
  }
  
  public function getCacheMode()
  {
    return $this->cacheMode;
  }
  
  public function setClientTtl($clientTtl)
  {
    $this->clientTtl = $clientTtl;
  }
  
  public function getClientTtl()
  {
    return $this->clientTtl;
  }
  
  public function setDefaultTtl($defaultTtl)
  {
    $this->defaultTtl = $defaultTtl;
  }
  
  public function getDefaultTtl()
  {
    return $this->defaultTtl;
  }
  
  public function setMaxTtl($maxTtl)
  {
    $this->maxTtl = $maxTtl;
  }
  
  public function getMaxTtl()
  {
    return $this->maxTtl;
  }
  
  public function setNegativeCaching($negativeCaching)
  {
    $this->negativeCaching = $negativeCaching;
  }
  
  public function getNegativeCaching()
  {
    return $this->negativeCaching;
  }
  
  public function setNegativeCachingPolicy($negativeCachingPolicy)
  {
    $this->negativeCachingPolicy = $negativeCachingPolicy;
  }
  
  public function getNegativeCachingPolicy()
  {
    return $this->negativeCachingPolicy;
  }
  
  public function setRequestCoalescing($requestCoalescing)
  {
    $this->requestCoalescing = $requestCoalescing;
  }
  
  public function getRequestCoalescing()
  {
    return $this->requestCoalescing;
  }
  
  public function setServeWhileStale($serveWhileStale)
  {
    $this->serveWhileStale = $serveWhileStale;
  }
  
  public function getServeWhileStale()
  {
    return $this->serveWhileStale;
  }
  
  public function setSignedUrlCacheMaxAgeSec($signedUrlCacheMaxAgeSec)
  {
    $this->signedUrlCacheMaxAgeSec = $signedUrlCacheMaxAgeSec;
  }
  
  public function getSignedUrlCacheMaxAgeSec()
  {
    return $this->signedUrlCacheMaxAgeSec;
  }
  
  public function setSignedUrlKeyNames($signedUrlKeyNames)
  {
    $this->signedUrlKeyNames = $signedUrlKeyNames;
  }
  
  public function getSignedUrlKeyNames()
  {
    return $this->signedUrlKeyNames;
  }
}


class_alias(BackendBucketCdnPolicy::class, 'Google_Service_Compute_BackendBucketCdnPolicy');
