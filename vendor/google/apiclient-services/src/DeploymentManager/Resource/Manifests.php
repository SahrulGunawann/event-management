<?php


namespace Google\Service\DeploymentManager\Resource;

use Google\Service\DeploymentManager\Manifest;
use Google\Service\DeploymentManager\ManifestsListResponse;


class Manifests extends \Google\Service\Resource
{
  
  public function get($project, $deployment, $manifest, $optParams = [])
  {
    $params = ['project' => $project, 'deployment' => $deployment, 'manifest' => $manifest];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Manifest::class);
  }
  
  public function listManifests($project, $deployment, $optParams = [])
  {
    $params = ['project' => $project, 'deployment' => $deployment];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ManifestsListResponse::class);
  }
}


class_alias(Manifests::class, 'Google_Service_DeploymentManager_Resource_Manifests');
