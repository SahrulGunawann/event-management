<?php


namespace Google\Service\CloudComposer\Resource;

use Google\Service\CloudComposer\ListWorkloadsResponse;


class ProjectsLocationsEnvironmentsWorkloads extends \Google\Service\Resource
{
  
  public function listProjectsLocationsEnvironmentsWorkloads($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListWorkloadsResponse::class);
  }
}


class_alias(ProjectsLocationsEnvironmentsWorkloads::class, 'Google_Service_CloudComposer_Resource_ProjectsLocationsEnvironmentsWorkloads');
