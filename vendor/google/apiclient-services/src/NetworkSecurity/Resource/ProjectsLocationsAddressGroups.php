<?php


namespace Google\Service\NetworkSecurity\Resource;

use Google\Service\NetworkSecurity\AddAddressGroupItemsRequest;
use Google\Service\NetworkSecurity\AddressGroup;
use Google\Service\NetworkSecurity\CloneAddressGroupItemsRequest;
use Google\Service\NetworkSecurity\GoogleIamV1Policy;
use Google\Service\NetworkSecurity\GoogleIamV1SetIamPolicyRequest;
use Google\Service\NetworkSecurity\GoogleIamV1TestIamPermissionsRequest;
use Google\Service\NetworkSecurity\GoogleIamV1TestIamPermissionsResponse;
use Google\Service\NetworkSecurity\ListAddressGroupReferencesResponse;
use Google\Service\NetworkSecurity\ListAddressGroupsResponse;
use Google\Service\NetworkSecurity\Operation;
use Google\Service\NetworkSecurity\RemoveAddressGroupItemsRequest;


class ProjectsLocationsAddressGroups extends \Google\Service\Resource
{
  
  public function addItems($addressGroup, AddAddressGroupItemsRequest $postBody, $optParams = [])
  {
    $params = ['addressGroup' => $addressGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addItems', [$params], Operation::class);
  }
  
  public function cloneItems($addressGroup, CloneAddressGroupItemsRequest $postBody, $optParams = [])
  {
    $params = ['addressGroup' => $addressGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cloneItems', [$params], Operation::class);
  }
  
  public function create($parent, AddressGroup $postBody, $optParams = [])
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
    return $this->call('get', [$params], AddressGroup::class);
  }
  
  public function getIamPolicy($resource, $optParams = [])
  {
    $params = ['resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], GoogleIamV1Policy::class);
  }
  
  public function listProjectsLocationsAddressGroups($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAddressGroupsResponse::class);
  }
  
  public function listReferences($addressGroup, $optParams = [])
  {
    $params = ['addressGroup' => $addressGroup];
    $params = array_merge($params, $optParams);
    return $this->call('listReferences', [$params], ListAddressGroupReferencesResponse::class);
  }
  
  public function patch($name, AddressGroup $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function removeItems($addressGroup, RemoveAddressGroupItemsRequest $postBody, $optParams = [])
  {
    $params = ['addressGroup' => $addressGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeItems', [$params], Operation::class);
  }
  
  public function setIamPolicy($resource, GoogleIamV1SetIamPolicyRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], GoogleIamV1Policy::class);
  }
  
  public function testIamPermissions($resource, GoogleIamV1TestIamPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], GoogleIamV1TestIamPermissionsResponse::class);
  }
}


class_alias(ProjectsLocationsAddressGroups::class, 'Google_Service_NetworkSecurity_Resource_ProjectsLocationsAddressGroups');
