<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\ExternalVpnGateway;
use Google\Service\Compute\ExternalVpnGatewayList;
use Google\Service\Compute\GlobalSetLabelsRequest;
use Google\Service\Compute\Operation;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;


class ExternalVpnGateways extends \Google\Service\Resource
{
  
  public function delete($project, $externalVpnGateway, $optParams = [])
  {
    $params = ['project' => $project, 'externalVpnGateway' => $externalVpnGateway];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $externalVpnGateway, $optParams = [])
  {
    $params = ['project' => $project, 'externalVpnGateway' => $externalVpnGateway];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ExternalVpnGateway::class);
  }
  
  public function insert($project, ExternalVpnGateway $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listExternalVpnGateways($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ExternalVpnGatewayList::class);
  }
  
  public function setLabels($project, $resource, GlobalSetLabelsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setLabels', [$params], Operation::class);
  }
  
  public function testIamPermissions($project, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
}


class_alias(ExternalVpnGateways::class, 'Google_Service_Compute_Resource_ExternalVpnGateways');
