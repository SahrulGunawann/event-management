<?php


namespace Google\Service\Storage\Resource;

use Google\Service\Storage\AnywhereCache as AnywhereCacheModel;
use Google\Service\Storage\AnywhereCaches;
use Google\Service\Storage\GoogleLongrunningOperation;


class AnywhereCache extends \Google\Service\Resource
{
  
  public function disable($bucket, $anywhereCacheId, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'anywhereCacheId' => $anywhereCacheId];
    $params = array_merge($params, $optParams);
    return $this->call('disable', [$params], AnywhereCacheModel::class);
  }
  
  public function get($bucket, $anywhereCacheId, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'anywhereCacheId' => $anywhereCacheId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AnywhereCacheModel::class);
  }
  
  public function insert($bucket, AnywhereCacheModel $postBody, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listAnywhereCache($bucket, $optParams = [])
  {
    $params = ['bucket' => $bucket];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AnywhereCaches::class);
  }
  
  public function pause($bucket, $anywhereCacheId, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'anywhereCacheId' => $anywhereCacheId];
    $params = array_merge($params, $optParams);
    return $this->call('pause', [$params], AnywhereCacheModel::class);
  }
  
  public function resume($bucket, $anywhereCacheId, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'anywhereCacheId' => $anywhereCacheId];
    $params = array_merge($params, $optParams);
    return $this->call('resume', [$params], AnywhereCacheModel::class);
  }
  
  public function update($bucket, $anywhereCacheId, AnywhereCacheModel $postBody, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'anywhereCacheId' => $anywhereCacheId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(AnywhereCache::class, 'Google_Service_Storage_Resource_AnywhereCache');
