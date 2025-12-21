<?php


namespace Google\Service\CloudIot\Resource;

use Google\Service\CloudIot\ListDeviceStatesResponse;


class ProjectsLocationsRegistriesDevicesStates extends \Google\Service\Resource
{
  
  public function listProjectsLocationsRegistriesDevicesStates($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDeviceStatesResponse::class);
  }
}


class_alias(ProjectsLocationsRegistriesDevicesStates::class, 'Google_Service_CloudIot_Resource_ProjectsLocationsRegistriesDevicesStates');
