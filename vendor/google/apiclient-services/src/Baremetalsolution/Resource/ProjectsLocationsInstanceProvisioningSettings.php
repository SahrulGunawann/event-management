<?php


namespace Google\Service\Baremetalsolution\Resource;

use Google\Service\Baremetalsolution\FetchInstanceProvisioningSettingsResponse;


class ProjectsLocationsInstanceProvisioningSettings extends \Google\Service\Resource
{
  
  public function fetch($location, $optParams = [])
  {
    $params = ['location' => $location];
    $params = array_merge($params, $optParams);
    return $this->call('fetch', [$params], FetchInstanceProvisioningSettingsResponse::class);
  }
}


class_alias(ProjectsLocationsInstanceProvisioningSettings::class, 'Google_Service_Baremetalsolution_Resource_ProjectsLocationsInstanceProvisioningSettings');
