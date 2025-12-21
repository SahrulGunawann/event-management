<?php


namespace Google\Service\ArtifactRegistry\Resource;

use Google\Service\ArtifactRegistry\UploadKfpArtifactMediaResponse;
use Google\Service\ArtifactRegistry\UploadKfpArtifactRequest;


class ProjectsLocationsRepositoriesKfpArtifacts extends \Google\Service\Resource
{
  
  public function upload($parent, UploadKfpArtifactRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], UploadKfpArtifactMediaResponse::class);
  }
}


class_alias(ProjectsLocationsRepositoriesKfpArtifacts::class, 'Google_Service_ArtifactRegistry_Resource_ProjectsLocationsRepositoriesKfpArtifacts');
