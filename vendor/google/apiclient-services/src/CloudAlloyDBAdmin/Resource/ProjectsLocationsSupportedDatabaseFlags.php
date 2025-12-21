<?php


namespace Google\Service\CloudAlloyDBAdmin\Resource;

use Google\Service\CloudAlloyDBAdmin\ListSupportedDatabaseFlagsResponse;


class ProjectsLocationsSupportedDatabaseFlags extends \Google\Service\Resource
{
  
  public function listProjectsLocationsSupportedDatabaseFlags($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSupportedDatabaseFlagsResponse::class);
  }
}


class_alias(ProjectsLocationsSupportedDatabaseFlags::class, 'Google_Service_CloudAlloyDBAdmin_Resource_ProjectsLocationsSupportedDatabaseFlags');
