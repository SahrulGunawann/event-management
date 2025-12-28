<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\CacheInvalidationRule;
use Google\Service\Compute\Operation;
use Google\Service\Compute\UrlMap;
use Google\Service\Compute\UrlMapList;
use Google\Service\Compute\UrlMapsAggregatedList;
use Google\Service\Compute\UrlMapsValidateRequest;
use Google\Service\Compute\UrlMapsValidateResponse;


class UrlMaps extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], UrlMapsAggregatedList::class);
  }
  
  public function delete($project, $urlMap, $optParams = [])
  {
    $params = ['project' => $project, 'urlMap' => $urlMap];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $urlMap, $optParams = [])
  {
    $params = ['project' => $project, 'urlMap' => $urlMap];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], UrlMap::class);
  }
  
  public function insert($project, UrlMap $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function invalidateCache($project, $urlMap, CacheInvalidationRule $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'urlMap' => $urlMap, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('invalidateCache', [$params], Operation::class);
  }
  
  public function listUrlMaps($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], UrlMapList::class);
  }
  
  public function patch($project, $urlMap, UrlMap $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'urlMap' => $urlMap, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function update($project, $urlMap, UrlMap $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'urlMap' => $urlMap, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
  
  public function validate($project, $urlMap, UrlMapsValidateRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'urlMap' => $urlMap, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('validate', [$params], UrlMapsValidateResponse::class);
  }
}


class_alias(UrlMaps::class, 'Google_Service_Compute_Resource_UrlMaps');
