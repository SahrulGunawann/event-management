<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\CheckCompatibilityRequest;
use Google\Service\ManagedKafka\CheckCompatibilityResponse;


class ProjectsLocationsSchemaRegistriesContextsCompatibility extends \Google\Service\Resource
{
  
  public function checkCompatibility($name, CheckCompatibilityRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('checkCompatibility', [$params], CheckCompatibilityResponse::class);
  }
}


class_alias(ProjectsLocationsSchemaRegistriesContextsCompatibility::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsSchemaRegistriesContextsCompatibility');
