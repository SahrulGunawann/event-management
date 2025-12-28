<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\RegionSetLabelsRequest;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;
use Google\Service\Compute\VpnGateway;
use Google\Service\Compute\VpnGatewayAggregatedList;
use Google\Service\Compute\VpnGatewayList;
use Google\Service\Compute\VpnGatewaysGetStatusResponse;


class VpnGateways extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], VpnGatewayAggregatedList::class);
  }
  
  public function delete($project, $region, $vpnGateway, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'vpnGateway' => $vpnGateway];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $vpnGateway, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'vpnGateway' => $vpnGateway];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], VpnGateway::class);
  }
  
  public function getStatus($project, $region, $vpnGateway, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'vpnGateway' => $vpnGateway];
    $params = array_merge($params, $optParams);
    return $this->call('getStatus', [$params], VpnGatewaysGetStatusResponse::class);
  }
  
  public function insert($project, $region, VpnGateway $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listVpnGateways($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VpnGatewayList::class);
  }
  
  public function setLabels($project, $region, $resource, RegionSetLabelsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setLabels', [$params], Operation::class);
  }
  
  public function testIamPermissions($project, $region, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
}


class_alias(VpnGateways::class, 'Google_Service_Compute_Resource_VpnGateways');
