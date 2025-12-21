<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\Policy;
use Google\Service\Compute\RegionSetPolicyRequest;
use Google\Service\Compute\ServiceAttachment;
use Google\Service\Compute\ServiceAttachmentAggregatedList;
use Google\Service\Compute\ServiceAttachmentList;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;


class ServiceAttachments extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], ServiceAttachmentAggregatedList::class);
  }
  
  public function delete($project, $region, $serviceAttachment, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'serviceAttachment' => $serviceAttachment];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $serviceAttachment, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'serviceAttachment' => $serviceAttachment];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ServiceAttachment::class);
  }
  
  public function getIamPolicy($project, $region, $resource, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function insert($project, $region, ServiceAttachment $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listServiceAttachments($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ServiceAttachmentList::class);
  }
  
  public function patch($project, $region, $serviceAttachment, ServiceAttachment $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'serviceAttachment' => $serviceAttachment, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function setIamPolicy($project, $region, $resource, RegionSetPolicyRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], Policy::class);
  }
  
  public function testIamPermissions($project, $region, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
}


class_alias(ServiceAttachments::class, 'Google_Service_Compute_Resource_ServiceAttachments');
