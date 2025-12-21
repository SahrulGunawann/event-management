<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\SslPolicyReference;
use Google\Service\Compute\TargetHttpsProxiesSetCertificateMapRequest;
use Google\Service\Compute\TargetHttpsProxiesSetQuicOverrideRequest;
use Google\Service\Compute\TargetHttpsProxiesSetSslCertificatesRequest;
use Google\Service\Compute\TargetHttpsProxy;
use Google\Service\Compute\TargetHttpsProxyAggregatedList;
use Google\Service\Compute\TargetHttpsProxyList;
use Google\Service\Compute\UrlMapReference;


class TargetHttpsProxies extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], TargetHttpsProxyAggregatedList::class);
  }
  
  public function delete($project, $targetHttpsProxy, $optParams = [])
  {
    $params = ['project' => $project, 'targetHttpsProxy' => $targetHttpsProxy];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $targetHttpsProxy, $optParams = [])
  {
    $params = ['project' => $project, 'targetHttpsProxy' => $targetHttpsProxy];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TargetHttpsProxy::class);
  }
  
  public function insert($project, TargetHttpsProxy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listTargetHttpsProxies($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TargetHttpsProxyList::class);
  }
  
  public function patch($project, $targetHttpsProxy, TargetHttpsProxy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetHttpsProxy' => $targetHttpsProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function setCertificateMap($project, $targetHttpsProxy, TargetHttpsProxiesSetCertificateMapRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetHttpsProxy' => $targetHttpsProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setCertificateMap', [$params], Operation::class);
  }
  
  public function setQuicOverride($project, $targetHttpsProxy, TargetHttpsProxiesSetQuicOverrideRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetHttpsProxy' => $targetHttpsProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setQuicOverride', [$params], Operation::class);
  }
  
  public function setSslCertificates($project, $targetHttpsProxy, TargetHttpsProxiesSetSslCertificatesRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetHttpsProxy' => $targetHttpsProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setSslCertificates', [$params], Operation::class);
  }
  
  public function setSslPolicy($project, $targetHttpsProxy, SslPolicyReference $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetHttpsProxy' => $targetHttpsProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setSslPolicy', [$params], Operation::class);
  }
  
  public function setUrlMap($project, $targetHttpsProxy, UrlMapReference $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetHttpsProxy' => $targetHttpsProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setUrlMap', [$params], Operation::class);
  }
}


class_alias(TargetHttpsProxies::class, 'Google_Service_Compute_Resource_TargetHttpsProxies');
