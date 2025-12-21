<?php


namespace Google\Service\DiscoveryEngine\Resource;

use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1BatchUpdateUserLicensesRequest;
use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1UserStore;
use Google\Service\DiscoveryEngine\GoogleLongrunningOperation;


class ProjectsLocationsUserStores extends \Google\Service\Resource
{
  
  public function batchUpdateUserLicenses($parent, GoogleCloudDiscoveryengineV1BatchUpdateUserLicensesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchUpdateUserLicenses', [$params], GoogleLongrunningOperation::class);
  }
  
  public function create($parent, GoogleCloudDiscoveryengineV1UserStore $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudDiscoveryengineV1UserStore::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDiscoveryengineV1UserStore::class);
  }
  
  public function patch($name, GoogleCloudDiscoveryengineV1UserStore $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudDiscoveryengineV1UserStore::class);
  }
}


class_alias(ProjectsLocationsUserStores::class, 'Google_Service_DiscoveryEngine_Resource_ProjectsLocationsUserStores');
