<?php


namespace Google\Service\Advisorynotifications\Resource;

use Google\Service\Advisorynotifications\GoogleCloudAdvisorynotificationsV1Settings;


class OrganizationsLocations extends \Google\Service\Resource
{
  
  public function getSettings($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getSettings', [$params], GoogleCloudAdvisorynotificationsV1Settings::class);
  }
  
  public function updateSettings($name, GoogleCloudAdvisorynotificationsV1Settings $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateSettings', [$params], GoogleCloudAdvisorynotificationsV1Settings::class);
  }
}


class_alias(OrganizationsLocations::class, 'Google_Service_Advisorynotifications_Resource_OrganizationsLocations');
