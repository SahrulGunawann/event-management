<?php


namespace Google\Service\MigrationCenterAPI\Resource;

use Google\Service\MigrationCenterAPI\ErrorFrame;
use Google\Service\MigrationCenterAPI\ListErrorFramesResponse;


class ProjectsLocationsSourcesErrorFrames extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ErrorFrame::class);
  }
  
  public function listProjectsLocationsSourcesErrorFrames($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListErrorFramesResponse::class);
  }
}


class_alias(ProjectsLocationsSourcesErrorFrames::class, 'Google_Service_MigrationCenterAPI_Resource_ProjectsLocationsSourcesErrorFrames');
