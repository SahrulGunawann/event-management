<?php


namespace Google\Service\ArtifactRegistry\Resource;

use Google\Service\ArtifactRegistry\UploadGenericArtifactMediaResponse;
use Google\Service\ArtifactRegistry\UploadGenericArtifactRequest;


class ProjectsLocationsRepositoriesGenericArtifacts extends \Google\Service\Resource
{
  
  public function upload($parent, UploadGenericArtifactRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], UploadGenericArtifactMediaResponse::class);
  }
}


class_alias(ProjectsLocationsRepositoriesGenericArtifacts::class, 'Google_Service_ArtifactRegistry_Resource_ProjectsLocationsRepositoriesGenericArtifacts');
