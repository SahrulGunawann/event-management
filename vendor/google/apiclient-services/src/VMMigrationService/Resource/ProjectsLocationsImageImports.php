<?php


namespace Google\Service\VMMigrationService\Resource;

use Google\Service\VMMigrationService\ImageImport;
use Google\Service\VMMigrationService\ListImageImportsResponse;
use Google\Service\VMMigrationService\Operation;


class ProjectsLocationsImageImports extends \Google\Service\Resource
{
  
  public function create($parent, ImageImport $postBody, $optParams = [])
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
    return $this->call('get', [$params], ImageImport::class);
  }
  
  public function listProjectsLocationsImageImports($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListImageImportsResponse::class);
  }
}


class_alias(ProjectsLocationsImageImports::class, 'Google_Service_VMMigrationService_Resource_ProjectsLocationsImageImports');
