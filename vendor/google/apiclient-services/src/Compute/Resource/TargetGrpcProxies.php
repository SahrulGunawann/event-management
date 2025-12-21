<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\TargetGrpcProxy;
use Google\Service\Compute\TargetGrpcProxyList;


class TargetGrpcProxies extends \Google\Service\Resource
{
  
  public function delete($project, $targetGrpcProxy, $optParams = [])
  {
    $params = ['project' => $project, 'targetGrpcProxy' => $targetGrpcProxy];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $targetGrpcProxy, $optParams = [])
  {
    $params = ['project' => $project, 'targetGrpcProxy' => $targetGrpcProxy];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TargetGrpcProxy::class);
  }
  
  public function insert($project, TargetGrpcProxy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listTargetGrpcProxies($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TargetGrpcProxyList::class);
  }
  
  public function patch($project, $targetGrpcProxy, TargetGrpcProxy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetGrpcProxy' => $targetGrpcProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(TargetGrpcProxies::class, 'Google_Service_Compute_Resource_TargetGrpcProxies');
