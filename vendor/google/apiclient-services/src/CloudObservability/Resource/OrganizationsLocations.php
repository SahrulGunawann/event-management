<?php


namespace Google\Service\CloudObservability\Resource;

use Google\Service\CloudObservability\Operation;
use Google\Service\CloudObservability\Settings;


class OrganizationsLocations extends \Google\Service\Resource
{
  
  public function getSettings($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getSettings', [$params], Settings::class);
  }
  
  public function updateSettings($name, Settings $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateSettings', [$params], Operation::class);
  }
}


class_alias(OrganizationsLocations::class, 'Google_Service_CloudObservability_Resource_OrganizationsLocations');
