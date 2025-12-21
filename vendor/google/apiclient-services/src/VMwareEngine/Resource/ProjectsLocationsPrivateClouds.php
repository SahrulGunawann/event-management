<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\AcceleratePrivateCloudDeletionRequest;
use Google\Service\VMwareEngine\Credentials;
use Google\Service\VMwareEngine\DnsForwarding;
use Google\Service\VMwareEngine\ListPrivateCloudsResponse;
use Google\Service\VMwareEngine\Operation;
use Google\Service\VMwareEngine\Policy;
use Google\Service\VMwareEngine\PrivateCloud;
use Google\Service\VMwareEngine\ResetNsxCredentialsRequest;
use Google\Service\VMwareEngine\ResetVcenterCredentialsRequest;
use Google\Service\VMwareEngine\SetIamPolicyRequest;
use Google\Service\VMwareEngine\TestIamPermissionsRequest;
use Google\Service\VMwareEngine\TestIamPermissionsResponse;
use Google\Service\VMwareEngine\UndeletePrivateCloudRequest;


class ProjectsLocationsPrivateClouds extends \Google\Service\Resource
{
  
  public function create($parent, PrivateCloud $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PrivateCloud::class);
  }
  
  public function getDnsForwarding($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getDnsForwarding', [$params], DnsForwarding::class);
  }
  
  public function getIamPolicy($resource, $optParams = [])
  {
    $params = ['resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function listProjectsLocationsPrivateClouds($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPrivateCloudsResponse::class);
  }
  
  public function patch($name, PrivateCloud $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function privateCloudDeletionNow($name, AcceleratePrivateCloudDeletionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('privateCloudDeletionNow', [$params], Operation::class);
  }
  
  public function resetNsxCredentials($privateCloud, ResetNsxCredentialsRequest $postBody, $optParams = [])
  {
    $params = ['privateCloud' => $privateCloud, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resetNsxCredentials', [$params], Operation::class);
  }
  
  public function resetVcenterCredentials($privateCloud, ResetVcenterCredentialsRequest $postBody, $optParams = [])
  {
    $params = ['privateCloud' => $privateCloud, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resetVcenterCredentials', [$params], Operation::class);
  }
  
  public function setIamPolicy($resource, SetIamPolicyRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], Policy::class);
  }
  
  public function showNsxCredentials($privateCloud, $optParams = [])
  {
    $params = ['privateCloud' => $privateCloud];
    $params = array_merge($params, $optParams);
    return $this->call('showNsxCredentials', [$params], Credentials::class);
  }
  
  public function showVcenterCredentials($privateCloud, $optParams = [])
  {
    $params = ['privateCloud' => $privateCloud];
    $params = array_merge($params, $optParams);
    return $this->call('showVcenterCredentials', [$params], Credentials::class);
  }
  
  public function testIamPermissions($resource, TestIamPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestIamPermissionsResponse::class);
  }
  
  public function undelete($name, UndeletePrivateCloudRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('undelete', [$params], Operation::class);
  }
  
  public function updateDnsForwarding($name, DnsForwarding $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateDnsForwarding', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsPrivateClouds::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocationsPrivateClouds');
