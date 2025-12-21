<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\TargetHttpProxy;
use Google\Service\Compute\TargetHttpProxyList;
use Google\Service\Compute\UrlMapReference;


class RegionTargetHttpProxies extends \Google\Service\Resource
{
  
  public function delete($project, $region, $targetHttpProxy, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetHttpProxy' => $targetHttpProxy];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $targetHttpProxy, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetHttpProxy' => $targetHttpProxy];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TargetHttpProxy::class);
  }
  
  public function insert($project, $region, TargetHttpProxy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listRegionTargetHttpProxies($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TargetHttpProxyList::class);
  }
  
  public function setUrlMap($project, $region, $targetHttpProxy, UrlMapReference $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetHttpProxy' => $targetHttpProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setUrlMap', [$params], Operation::class);
  }
}


class_alias(RegionTargetHttpProxies::class, 'Google_Service_Compute_Resource_RegionTargetHttpProxies');
