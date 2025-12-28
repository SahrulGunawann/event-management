<?php


namespace Google\Service\ArtifactRegistry\Resource;

use Google\Service\ArtifactRegistry\DockerImage;
use Google\Service\ArtifactRegistry\ListDockerImagesResponse;


class ProjectsLocationsRepositoriesDockerImages extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DockerImage::class);
  }
  
  public function listProjectsLocationsRepositoriesDockerImages($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDockerImagesResponse::class);
  }
}


class_alias(ProjectsLocationsRepositoriesDockerImages::class, 'Google_Service_ArtifactRegistry_Resource_ProjectsLocationsRepositoriesDockerImages');
