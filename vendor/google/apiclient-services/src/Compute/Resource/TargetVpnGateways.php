<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\RegionSetLabelsRequest;
use Google\Service\Compute\TargetVpnGateway;
use Google\Service\Compute\TargetVpnGatewayAggregatedList;
use Google\Service\Compute\TargetVpnGatewayList;


class TargetVpnGateways extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], TargetVpnGatewayAggregatedList::class);
  }
  
  public function delete($project, $region, $targetVpnGateway, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetVpnGateway' => $targetVpnGateway];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $targetVpnGateway, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'targetVpnGateway' => $targetVpnGateway];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TargetVpnGateway::class);
  }
  
  public function insert($project, $region, TargetVpnGateway $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listTargetVpnGateways($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TargetVpnGatewayList::class);
  }
  
  public function setLabels($project, $region, $resource, RegionSetLabelsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setLabels', [$params], Operation::class);
  }
}


class_alias(TargetVpnGateways::class, 'Google_Service_Compute_Resource_TargetVpnGateways');
