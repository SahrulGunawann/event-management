<?php


namespace Google\Service\ArtifactRegistry\Resource;

use Google\Service\ArtifactRegistry\ListNpmPackagesResponse;
use Google\Service\ArtifactRegistry\NpmPackage;


class ProjectsLocationsRepositoriesNpmPackages extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], NpmPackage::class);
  }
  
  public function listProjectsLocationsRepositoriesNpmPackages($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListNpmPackagesResponse::class);
  }
}


class_alias(ProjectsLocationsRepositoriesNpmPackages::class, 'Google_Service_ArtifactRegistry_Resource_ProjectsLocationsRepositoriesNpmPackages');
