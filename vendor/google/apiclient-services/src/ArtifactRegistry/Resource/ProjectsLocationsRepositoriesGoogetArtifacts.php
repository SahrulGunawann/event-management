<?php


namespace Google\Service\ArtifactRegistry\Resource;

use Google\Service\ArtifactRegistry\ImportGoogetArtifactsRequest;
use Google\Service\ArtifactRegistry\Operation;
use Google\Service\ArtifactRegistry\UploadGoogetArtifactMediaResponse;
use Google\Service\ArtifactRegistry\UploadGoogetArtifactRequest;


class ProjectsLocationsRepositoriesGoogetArtifacts extends \Google\Service\Resource
{
  
  public function import($parent, ImportGoogetArtifactsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('import', [$params], Operation::class);
  }
  
  public function upload($parent, UploadGoogetArtifactRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], UploadGoogetArtifactMediaResponse::class);
  }
}


class_alias(ProjectsLocationsRepositoriesGoogetArtifacts::class, 'Google_Service_ArtifactRegistry_Resource_ProjectsLocationsRepositoriesGoogetArtifacts');
