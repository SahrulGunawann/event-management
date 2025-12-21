<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\Project;
use Google\Service\Dfareporting\ProjectsListResponse;


class Projects extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Project::class);
  }
  
  public function listProjects($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ProjectsListResponse::class);
  }
}


class_alias(Projects::class, 'Google_Service_Dfareporting_Resource_Projects');
