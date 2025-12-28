<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\NatIpInfoResponse;
use Google\Service\Compute\Operation;
use Google\Service\Compute\RoutePolicy;
use Google\Service\Compute\Router;
use Google\Service\Compute\RouterAggregatedList;
use Google\Service\Compute\RouterList;
use Google\Service\Compute\RouterStatusResponse;
use Google\Service\Compute\RoutersGetRoutePolicyResponse;
use Google\Service\Compute\RoutersListBgpRoutes;
use Google\Service\Compute\RoutersListRoutePolicies;
use Google\Service\Compute\RoutersPreviewResponse;
use Google\Service\Compute\VmEndpointNatMappingsList;


class Routers extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], RouterAggregatedList::class);
  }
  
  public function delete($project, $region, $router, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'router' => $router];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function deleteRoutePolicy($project, $region, $router, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'router' => $router];
    $params = array_merge($params, $optParams);
    return $this->call('deleteRoutePolicy', [$params], Operation::class);
  }
  
  public function get($project, $region, $router, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'router' => $router];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Router::class);
  }
  
  public function getNatIpInfo($project, $region, $router, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'router' => $router];
    $params = array_merge($params, $optParams);
    return $this->call('getNatIpInfo', [$params], NatIpInfoResponse::class);
  }
  
  public function getNatMappingInfo($project, $region, $router, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'router' => $router];
    $params = array_merge($params, $optParams);
    return $this->call('getNatMappingInfo', [$params], VmEndpointNatMappingsList::class);
  }
  
  public function getRoutePolicy($project, $region, $router, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'router' => $router];
    $params = array_merge($params, $optParams);
    return $this->call('getRoutePolicy', [$params], RoutersGetRoutePolicyResponse::class);
  }
  
  public function getRouterStatus($project, $region, $router, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'router' => $router];
    $params = array_merge($params, $optParams);
    return $this->call('getRouterStatus', [$params], RouterStatusResponse::class);
  }
  
  public function insert($project, $region, Router $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listRouters($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], RouterList::class);
  }
  
  public function listBgpRoutes($project, $region, $router, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'router' => $router];
    $params = array_merge($params, $optParams);
    return $this->call('listBgpRoutes', [$params], RoutersListBgpRoutes::class);
  }
  
  public function listRoutePolicies($project, $region, $router, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'router' => $router];
    $params = array_merge($params, $optParams);
    return $this->call('listRoutePolicies', [$params], RoutersListRoutePolicies::class);
  }
  
  public function patch($project, $region, $router, Router $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'router' => $router, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function patchRoutePolicy($project, $region, $router, RoutePolicy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'router' => $router, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patchRoutePolicy', [$params], Operation::class);
  }
  
  public function preview($project, $region, $router, Router $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'router' => $router, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('preview', [$params], RoutersPreviewResponse::class);
  }
  
  public function update($project, $region, $router, Router $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'router' => $router, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
  
  public function updateRoutePolicy($project, $region, $router, RoutePolicy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'router' => $router, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateRoutePolicy', [$params], Operation::class);
  }
}


class_alias(Routers::class, 'Google_Service_Compute_Resource_Routers');
