<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\TargetTcpProxy;
use Google\Service\Compute\TargetTcpProxyList;


class RegionTargetTcpProxies extends \Google\Service\Resource
{
  
  public function delete($project, $region, $targetTcpProxy, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetTcpProxy' => $targetTcpProxy];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $targetTcpProxy, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetTcpProxy' => $targetTcpProxy];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TargetTcpProxy::class);
  }
  
  public function insert($project, $region, TargetTcpProxy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listRegionTargetTcpProxies($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TargetTcpProxyList::class);
  }
}


class_alias(RegionTargetTcpProxies::class, 'Google_Service_Compute_Resource_RegionTargetTcpProxies');
