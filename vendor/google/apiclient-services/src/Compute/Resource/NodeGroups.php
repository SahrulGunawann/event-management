<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\NodeGroup;
use Google\Service\Compute\NodeGroupAggregatedList;
use Google\Service\Compute\NodeGroupList;
use Google\Service\Compute\NodeGroupsAddNodesRequest;
use Google\Service\Compute\NodeGroupsDeleteNodesRequest;
use Google\Service\Compute\NodeGroupsListNodes;
use Google\Service\Compute\NodeGroupsPerformMaintenanceRequest;
use Google\Service\Compute\NodeGroupsSetNodeTemplateRequest;
use Google\Service\Compute\NodeGroupsSimulateMaintenanceEventRequest;
use Google\Service\Compute\Operation;
use Google\Service\Compute\Policy;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;
use Google\Service\Compute\ZoneSetPolicyRequest;


class NodeGroups extends \Google\Service\Resource
{
  
  public function addNodes($project, $zone, $nodeGroup, NodeGroupsAddNodesRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'nodeGroup' => $nodeGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addNodes', [$params], Operation::class);
  }
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], NodeGroupAggregatedList::class);
  }
  
  public function delete($project, $zone, $nodeGroup, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'nodeGroup' => $nodeGroup];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function deleteNodes($project, $zone, $nodeGroup, NodeGroupsDeleteNodesRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'nodeGroup' => $nodeGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('deleteNodes', [$params], Operation::class);
  }
  
  public function get($project, $zone, $nodeGroup, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'nodeGroup' => $nodeGroup];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], NodeGroup::class);
  }
  
  public function getIamPolicy($project, $zone, $resource, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function insert($project, $zone, $initialNodeCount, NodeGroup $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'initialNodeCount' => $initialNodeCount, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listNodeGroups($project, $zone, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], NodeGroupList::class);
  }
  
  public function listNodes($project, $zone, $nodeGroup, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'nodeGroup' => $nodeGroup];
    $params = array_merge($params, $optParams);
    return $this->call('listNodes', [$params], NodeGroupsListNodes::class);
  }
  
  public function patch($project, $zone, $nodeGroup, NodeGroup $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'nodeGroup' => $nodeGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function performMaintenance($project, $zone, $nodeGroup, NodeGroupsPerformMaintenanceRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'nodeGroup' => $nodeGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('performMaintenance', [$params], Operation::class);
  }
  
  public function setIamPolicy($project, $zone, $resource, ZoneSetPolicyRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], Policy::class);
  }
  
  public function setNodeTemplate($project, $zone, $nodeGroup, NodeGroupsSetNodeTemplateRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'nodeGroup' => $nodeGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setNodeTemplate', [$params], Operation::class);
  }
  
  public function simulateMaintenanceEvent($project, $zone, $nodeGroup, NodeGroupsSimulateMaintenanceEventRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'nodeGroup' => $nodeGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('simulateMaintenanceEvent', [$params], Operation::class);
  }
  
  public function testIamPermissions($project, $zone, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
}


class_alias(NodeGroups::class, 'Google_Service_Compute_Resource_NodeGroups');
