<?php


namespace Google\Service\VMMigrationService\Resource;

use Google\Service\VMMigrationService\FetchInventoryResponse;
use Google\Service\VMMigrationService\FetchStorageInventoryResponse;
use Google\Service\VMMigrationService\ListSourcesResponse;
use Google\Service\VMMigrationService\Operation;
use Google\Service\VMMigrationService\Source;


class ProjectsLocationsSources extends \Google\Service\Resource
{
  
  public function create($parent, Source $postBody, $optParams = [])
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
  
  public function fetchInventory($source, $optParams = [])
  {
    $params = ['source' => $source];
    $params = array_merge($params, $optParams);
    return $this->call('fetchInventory', [$params], FetchInventoryResponse::class);
  }
  
  public function fetchStorageInventory($source, $optParams = [])
  {
    $params = ['source' => $source];
    $params = array_merge($params, $optParams);
    return $this->call('fetchStorageInventory', [$params], FetchStorageInventoryResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Source::class);
  }
  
  public function listProjectsLocationsSources($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSourcesResponse::class);
  }
  
  public function patch($name, Source $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsSources::class, 'Google_Service_VMMigrationService_Resource_ProjectsLocationsSources');
