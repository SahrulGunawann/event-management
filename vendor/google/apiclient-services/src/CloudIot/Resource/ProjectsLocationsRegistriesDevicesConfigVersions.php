<?php


namespace Google\Service\CloudIot\Resource;

use Google\Service\CloudIot\ListDeviceConfigVersionsResponse;


class ProjectsLocationsRegistriesDevicesConfigVersions extends \Google\Service\Resource
{
  
  public function listProjectsLocationsRegistriesDevicesConfigVersions($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDeviceConfigVersionsResponse::class);
  }
}


class_alias(ProjectsLocationsRegistriesDevicesConfigVersions::class, 'Google_Service_CloudIot_Resource_ProjectsLocationsRegistriesDevicesConfigVersions');
