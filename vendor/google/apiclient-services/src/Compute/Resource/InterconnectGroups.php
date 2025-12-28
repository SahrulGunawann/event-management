<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\GlobalSetPolicyRequest;
use Google\Service\Compute\InterconnectGroup;
use Google\Service\Compute\InterconnectGroupsCreateMembersRequest;
use Google\Service\Compute\InterconnectGroupsGetOperationalStatusResponse;
use Google\Service\Compute\InterconnectGroupsListResponse;
use Google\Service\Compute\Operation;
use Google\Service\Compute\Policy;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;


class InterconnectGroups extends \Google\Service\Resource
{
  
  public function createMembers($project, $interconnectGroup, InterconnectGroupsCreateMembersRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'interconnectGroup' => $interconnectGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('createMembers', [$params], Operation::class);
  }
  
  public function delete($project, $interconnectGroup, $optParams = [])
  {
    $params = ['project' => $project, 'interconnectGroup' => $interconnectGroup];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $interconnectGroup, $optParams = [])
  {
    $params = ['project' => $project, 'interconnectGroup' => $interconnectGroup];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], InterconnectGroup::class);
  }
  
  public function getIamPolicy($project, $resource, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function getOperationalStatus($project, $interconnectGroup, $optParams = [])
  {
    $params = ['project' => $project, 'interconnectGroup' => $interconnectGroup];
    $params = array_merge($params, $optParams);
    return $this->call('getOperationalStatus', [$params], InterconnectGroupsGetOperationalStatusResponse::class);
  }
  
  public function insert($project, InterconnectGroup $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listInterconnectGroups($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], InterconnectGroupsListResponse::class);
  }
  
  public function patch($project, $interconnectGroup, InterconnectGroup $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'interconnectGroup' => $interconnectGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function setIamPolicy($project, $resource, GlobalSetPolicyRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], Policy::class);
  }
  
  public function testIamPermissions($project, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
}


class_alias(InterconnectGroups::class, 'Google_Service_Compute_Resource_InterconnectGroups');
