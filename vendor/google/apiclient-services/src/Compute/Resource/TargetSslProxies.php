<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\SslPolicyReference;
use Google\Service\Compute\TargetSslProxiesSetBackendServiceRequest;
use Google\Service\Compute\TargetSslProxiesSetCertificateMapRequest;
use Google\Service\Compute\TargetSslProxiesSetProxyHeaderRequest;
use Google\Service\Compute\TargetSslProxiesSetSslCertificatesRequest;
use Google\Service\Compute\TargetSslProxy;
use Google\Service\Compute\TargetSslProxyList;


class TargetSslProxies extends \Google\Service\Resource
{
  
  public function delete($project, $targetSslProxy, $optParams = [])
  {
    $params = ['project' => $project, 'targetSslProxy' => $targetSslProxy];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $targetSslProxy, $optParams = [])
  {
    $params = ['project' => $project, 'targetSslProxy' => $targetSslProxy];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TargetSslProxy::class);
  }
  
  public function insert($project, TargetSslProxy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listTargetSslProxies($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TargetSslProxyList::class);
  }
  
  public function setBackendService($project, $targetSslProxy, TargetSslProxiesSetBackendServiceRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetSslProxy' => $targetSslProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setBackendService', [$params], Operation::class);
  }
  
  public function setCertificateMap($project, $targetSslProxy, TargetSslProxiesSetCertificateMapRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetSslProxy' => $targetSslProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setCertificateMap', [$params], Operation::class);
  }
  
  public function setProxyHeader($project, $targetSslProxy, TargetSslProxiesSetProxyHeaderRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetSslProxy' => $targetSslProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setProxyHeader', [$params], Operation::class);
  }
  
  public function setSslCertificates($project, $targetSslProxy, TargetSslProxiesSetSslCertificatesRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetSslProxy' => $targetSslProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setSslCertificates', [$params], Operation::class);
  }
  
  public function setSslPolicy($project, $targetSslProxy, SslPolicyReference $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'targetSslProxy' => $targetSslProxy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setSslPolicy', [$params], Operation::class);
  }
}


class_alias(TargetSslProxies::class, 'Google_Service_Compute_Resource_TargetSslProxies');
