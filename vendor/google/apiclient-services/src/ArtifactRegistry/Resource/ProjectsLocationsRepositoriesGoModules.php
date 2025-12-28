<?php


namespace Google\Service\ArtifactRegistry\Resource;

use Google\Service\ArtifactRegistry\UploadGoModuleMediaResponse;
use Google\Service\ArtifactRegistry\UploadGoModuleRequest;


class ProjectsLocationsRepositoriesGoModules extends \Google\Service\Resource
{
  
  public function upload($parent, UploadGoModuleRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], UploadGoModuleMediaResponse::class);
  }
}


class_alias(ProjectsLocationsRepositoriesGoModules::class, 'Google_Service_ArtifactRegistry_Resource_ProjectsLocationsRepositoriesGoModules');
