<?php


namespace Google\Service\ArtifactRegistry\Resource;

use Google\Service\ArtifactRegistry\ListMavenArtifactsResponse;
use Google\Service\ArtifactRegistry\MavenArtifact;


class ProjectsLocationsRepositoriesMavenArtifacts extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MavenArtifact::class);
  }
  
  public function listProjectsLocationsRepositoriesMavenArtifacts($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMavenArtifactsResponse::class);
  }
}


class_alias(ProjectsLocationsRepositoriesMavenArtifacts::class, 'Google_Service_ArtifactRegistry_Resource_ProjectsLocationsRepositoriesMavenArtifacts');
