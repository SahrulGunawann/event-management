<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\TargetHttpProxy;
use Google\Service\Compute\TargetHttpProxyAggregatedList;
use Google\Service\Compute\TargetHttpProxyList;
use Google\Service\Compute\UrlMapReference;


class TargetHttpProxies extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], TargetHttpProxyAggregatedList::class);
  }
  
  public function delete($project, $targetHttpProxy, $optParams = [])
  {
    $params = ['project' => $project, 'targetHttpProxy' => $targetHttpProxy];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $targetHttpProxy, $optParams = [])
  {
    $params = ['project' => $project, 'targetHttpProxy' => $targetHttpProxy];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TargetHttpProxy::class);
  }
  
  public function insert($project, TargetHttpProxy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listTargetHttpProxies($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TargetHttpProxyList::class);
  }
  
  public function patch($project, $targetHttpProxy, TargetHttpProxy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetHttpProxy' => $targetHttpProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function setUrlMap($project, $targetHttpProxy, UrlMapReference $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetHttpProxy' => $targetHttpProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setUrlMap', [$params], Operation::class);
  }
}


class_alias(TargetHttpProxies::class, 'Google_Service_Compute_Resource_TargetHttpProxies');
