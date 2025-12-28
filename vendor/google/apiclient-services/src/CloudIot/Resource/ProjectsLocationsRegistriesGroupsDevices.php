<?php


namespace Google\Service\CloudIot\Resource;

use Google\Service\CloudIot\ListDevicesResponse;


class ProjectsLocationsRegistriesGroupsDevices extends \Google\Service\Resource
{
  
  public function listProjectsLocationsRegistriesGroupsDevices($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDevicesResponse::class);
  }
}


class_alias(ProjectsLocationsRegistriesGroupsDevices::class, 'Google_Service_CloudIot_Resource_ProjectsLocationsRegistriesGroupsDevices');
