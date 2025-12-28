<?php


namespace Google\Service\DiscoveryEngine\Resource;

use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1LicenseConfig;


class ProjectsLocationsLicenseConfigs extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudDiscoveryengineV1LicenseConfig $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudDiscoveryengineV1LicenseConfig::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDiscoveryengineV1LicenseConfig::class);
  }
  
  public function patch($name, GoogleCloudDiscoveryengineV1LicenseConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudDiscoveryengineV1LicenseConfig::class);
  }
}


class_alias(ProjectsLocationsLicenseConfigs::class, 'Google_Service_DiscoveryEngine_Resource_ProjectsLocationsLicenseConfigs');
