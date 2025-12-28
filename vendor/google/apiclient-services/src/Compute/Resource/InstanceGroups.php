<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\InstanceGroup;
use Google\Service\Compute\InstanceGroupAggregatedList;
use Google\Service\Compute\InstanceGroupList;
use Google\Service\Compute\InstanceGroupsAddInstancesRequest;
use Google\Service\Compute\InstanceGroupsListInstances;
use Google\Service\Compute\InstanceGroupsListInstancesRequest;
use Google\Service\Compute\InstanceGroupsRemoveInstancesRequest;
use Google\Service\Compute\InstanceGroupsSetNamedPortsRequest;
use Google\Service\Compute\Operation;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;


class InstanceGroups extends \Google\Service\Resource
{
  
  public function addInstances($project, $zone, $instanceGroup, InstanceGroupsAddInstancesRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'instanceGroup' => $instanceGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addInstances', [$params], Operation::class);
  }
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], InstanceGroupAggregatedList::class);
  }
  
  public function delete($project, $zone, $instanceGroup, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'instanceGroup' => $instanceGroup];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $zone, $instanceGroup, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'instanceGroup' => $instanceGroup];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], InstanceGroup::class);
  }
  
  public function insert($project, $zone, InstanceGroup $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listInstanceGroups($project, $zone, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], InstanceGroupList::class);
  }
  
  public function listInstances($project, $zone, $instanceGroup, InstanceGroupsListInstancesRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'instanceGroup' => $instanceGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('listInstances', [$params], InstanceGroupsListInstances::class);
  }
  
  public function removeInstances($project, $zone, $instanceGroup, InstanceGroupsRemoveInstancesRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'instanceGroup' => $instanceGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeInstances', [$params], Operation::class);
  }
  
  public function setNamedPorts($project, $zone, $instanceGroup, InstanceGroupsSetNamedPortsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'instanceGroup' => $instanceGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setNamedPorts', [$params], Operation::class);
  }
  
  public function testIamPermissions($project, $zone, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
}


class_alias(InstanceGroups::class, 'Google_Service_Compute_Resource_InstanceGroups');
