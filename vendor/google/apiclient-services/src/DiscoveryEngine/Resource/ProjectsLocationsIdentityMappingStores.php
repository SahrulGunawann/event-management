<?php


namespace Google\Service\DiscoveryEngine\Resource;

use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1IdentityMappingStore;
use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1ImportIdentityMappingsRequest;
use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1ListIdentityMappingStoresResponse;
use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1ListIdentityMappingsResponse;
use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1PurgeIdentityMappingsRequest;
use Google\Service\DiscoveryEngine\GoogleLongrunningOperation;


class ProjectsLocationsIdentityMappingStores extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudDiscoveryengineV1IdentityMappingStore $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudDiscoveryengineV1IdentityMappingStore::class);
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
    return $this->call('get', [$params], GoogleCloudDiscoveryengineV1IdentityMappingStore::class);
  }
  
  public function importIdentityMappings($identityMappingStore, GoogleCloudDiscoveryengineV1ImportIdentityMappingsRequest $postBody, $optParams = [])
  {
    $params = ['identityMappingStore' => $identityMappingStore, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('importIdentityMappings', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listProjectsLocationsIdentityMappingStores($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDiscoveryengineV1ListIdentityMappingStoresResponse::class);
  }
  
  public function listIdentityMappings($identityMappingStore, $optParams = [])
  {
    $params = ['identityMappingStore' => $identityMappingStore];
    $params = array_merge($params, $optParams);
    return $this->call('listIdentityMappings', [$params], GoogleCloudDiscoveryengineV1ListIdentityMappingsResponse::class);
  }
  
  public function purgeIdentityMappings($identityMappingStore, GoogleCloudDiscoveryengineV1PurgeIdentityMappingsRequest $postBody, $optParams = [])
  {
    $params = ['identityMappingStore' => $identityMappingStore, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('purgeIdentityMappings', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsIdentityMappingStores::class, 'Google_Service_DiscoveryEngine_Resource_ProjectsLocationsIdentityMappingStores');
