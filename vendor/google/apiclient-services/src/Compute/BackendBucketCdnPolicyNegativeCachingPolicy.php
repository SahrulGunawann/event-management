<?php


namespace Google\Service\Compute;

class BackendBucketCdnPolicyNegativeCachingPolicy extends \Google\Model
{
  
  public $code;
  
  public $ttl;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
}


class_alias(BackendBucketCdnPolicyNegativeCachingPolicy::class, 'Google_Service_Compute_BackendBucketCdnPolicyNegativeCachingPolicy');
