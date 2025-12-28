<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\GlobalSetPolicyRequest;
use Google\Service\Compute\InterconnectAttachmentGroup;
use Google\Service\Compute\InterconnectAttachmentGroupsGetOperationalStatusResponse;
use Google\Service\Compute\InterconnectAttachmentGroupsListResponse;
use Google\Service\Compute\Operation;
use Google\Service\Compute\Policy;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;


class InterconnectAttachmentGroups extends \Google\Service\Resource
{
  
  public function delete($project, $interconnectAttachmentGroup, $optParams = [])
  {
    $params = ['project' => $project, 'interconnectAttachmentGroup' => $interconnectAttachmentGroup];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $interconnectAttachmentGroup, $optParams = [])
  {
    $params = ['project' => $project, 'interconnectAttachmentGroup' => $interconnectAttachmentGroup];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], InterconnectAttachmentGroup::class);
  }
  
  public function getIamPolicy($project, $resource, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function getOperationalStatus($project, $interconnectAttachmentGroup, $optParams = [])
  {
    $params = ['project' => $project, 'interconnectAttachmentGroup' => $interconnectAttachmentGroup];
    $params = array_merge($params, $optParams);
    return $this->call('getOperationalStatus', [$params], InterconnectAttachmentGroupsGetOperationalStatusResponse::class);
  }
  
  public function insert($project, InterconnectAttachmentGroup $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listInterconnectAttachmentGroups($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], InterconnectAttachmentGroupsListResponse::class);
  }
  
  public function patch($project, $interconnectAttachmentGroup, InterconnectAttachmentGroup $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'interconnectAttachmentGroup' => $interconnectAttachmentGroup, 'postBody' => $postBody];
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


class_alias(InterconnectAttachmentGroups::class, 'Google_Service_Compute_Resource_InterconnectAttachmentGroups');
