<?php


namespace Google\Service\DiscoveryEngine\Resource;

use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1WidgetConfig;


class ProjectsLocationsCollectionsDataStoresWidgetConfigs extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDiscoveryengineV1WidgetConfig::class);
  }
  
  public function patch($name, GoogleCloudDiscoveryengineV1WidgetConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudDiscoveryengineV1WidgetConfig::class);
  }
}


class_alias(ProjectsLocationsCollectionsDataStoresWidgetConfigs::class, 'Google_Service_DiscoveryEngine_Resource_ProjectsLocationsCollectionsDataStoresWidgetConfigs');
