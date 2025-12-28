<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\GoogleCloudApihubV1StyleGuideContents;


class ProjectsLocationsPluginsStyleGuide extends \Google\Service\Resource
{
  
  public function getContents($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getContents', [$params], GoogleCloudApihubV1StyleGuideContents::class);
  }
}


class_alias(ProjectsLocationsPluginsStyleGuide::class, 'Google_Service_APIhub_Resource_ProjectsLocationsPluginsStyleGuide');
