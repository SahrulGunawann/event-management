<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\GoogleCloudApihubV1Definition;


class ProjectsLocationsApisVersionsDefinitions extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApihubV1Definition::class);
  }
}


class_alias(ProjectsLocationsApisVersionsDefinitions::class, 'Google_Service_APIhub_Resource_ProjectsLocationsApisVersionsDefinitions');
