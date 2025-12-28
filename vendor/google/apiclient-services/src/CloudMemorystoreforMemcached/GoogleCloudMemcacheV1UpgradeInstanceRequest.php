<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class GoogleCloudMemcacheV1UpgradeInstanceRequest extends \Google\Model
{
  
  public const MEMCACHE_VERSION_MEMCACHE_VERSION_UNSPECIFIED = 'MEMCACHE_VERSION_UNSPECIFIED';
  
  public const MEMCACHE_VERSION_MEMCACHE_1_5 = 'MEMCACHE_1_5';
  
  public const MEMCACHE_VERSION_MEMCACHE_1_6_15 = 'MEMCACHE_1_6_15';
  
  public $memcacheVersion;

  
  public function setMemcacheVersion($memcacheVersion)
  {
    $this->memcacheVersion = $memcacheVersion;
  }
  
  public function getMemcacheVersion()
  {
    return $this->memcacheVersion;
  }
}


class_alias(GoogleCloudMemcacheV1UpgradeInstanceRequest::class, 'Google_Service_CloudMemorystoreforMemcached_GoogleCloudMemcacheV1UpgradeInstanceRequest');
