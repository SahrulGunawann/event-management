<?php


namespace Google\Service\Storage\Resource;

use Google\Service\Storage\AnywhereCache;
use Google\Service\Storage\AnywhereCaches as AnywhereCachesModel;
use Google\Service\Storage\GoogleLongrunningOperation;


class AnywhereCaches extends \Google\Service\Resource
{
  
  public function disable($bucket, $anywhereCacheId, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'anywhereCacheId' => $anywhereCacheId];
    $params = array_merge($params, $optParams);
    return $this->call('disable', [$params], AnywhereCache::class);
  }
  
  public function get($bucket, $anywhereCacheId, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'anywhereCacheId' => $anywhereCacheId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AnywhereCache::class);
  }
  
  public function insert($bucket, AnywhereCache $postBody, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listAnywhereCaches($bucket, $optParams = [])
  {
    $params = ['bucket' => $bucket];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AnywhereCachesModel::class);
  }
  
  public function pause($bucket, $anywhereCacheId, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'anywhereCacheId' => $anywhereCacheId];
    $params = array_merge($params, $optParams);
    return $this->call('pause', [$params], AnywhereCache::class);
  }
  
  public function resume($bucket, $anywhereCacheId, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'anywhereCacheId' => $anywhereCacheId];
    $params = array_merge($params, $optParams);
    return $this->call('resume', [$params], AnywhereCache::class);
  }
  
  public function update($bucket, $anywhereCacheId, AnywhereCache $postBody, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'anywhereCacheId' => $anywhereCacheId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(AnywhereCaches::class, 'Google_Service_Storage_Resource_AnywhereCaches');
