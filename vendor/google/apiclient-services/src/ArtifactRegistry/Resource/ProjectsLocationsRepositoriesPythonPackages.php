<?php


namespace Google\Service\ArtifactRegistry\Resource;

use Google\Service\ArtifactRegistry\ListPythonPackagesResponse;
use Google\Service\ArtifactRegistry\PythonPackage;


class ProjectsLocationsRepositoriesPythonPackages extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PythonPackage::class);
  }
  
  public function listProjectsLocationsRepositoriesPythonPackages($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPythonPackagesResponse::class);
  }
}


class_alias(ProjectsLocationsRepositoriesPythonPackages::class, 'Google_Service_ArtifactRegistry_Resource_ProjectsLocationsRepositoriesPythonPackages');
