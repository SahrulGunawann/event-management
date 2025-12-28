<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\TargetTcpProxiesSetBackendServiceRequest;
use Google\Service\Compute\TargetTcpProxiesSetProxyHeaderRequest;
use Google\Service\Compute\TargetTcpProxy;
use Google\Service\Compute\TargetTcpProxyAggregatedList;
use Google\Service\Compute\TargetTcpProxyList;


class TargetTcpProxies extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], TargetTcpProxyAggregatedList::class);
  }
  
  public function delete($project, $targetTcpProxy, $optParams = [])
  {
    $params = ['project' => $project, 'targetTcpProxy' => $targetTcpProxy];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $targetTcpProxy, $optParams = [])
  {
    $params = ['project' => $project, 'targetTcpProxy' => $targetTcpProxy];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TargetTcpProxy::class);
  }
  
  public function insert($project, TargetTcpProxy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listTargetTcpProxies($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TargetTcpProxyList::class);
  }
  
  public function setBackendService($project, $targetTcpProxy, TargetTcpProxiesSetBackendServiceRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetTcpProxy' => $targetTcpProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setBackendService', [$params], Operation::class);
  }
  
  public function setProxyHeader($project, $targetTcpProxy, TargetTcpProxiesSetProxyHeaderRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetTcpProxy' => $targetTcpProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setProxyHeader', [$params], Operation::class);
  }
}


class_alias(TargetTcpProxies::class, 'Google_Service_Compute_Resource_TargetTcpProxies');
