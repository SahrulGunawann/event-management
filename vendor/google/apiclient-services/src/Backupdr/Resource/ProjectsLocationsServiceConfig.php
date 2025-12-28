<?php


namespace Google\Service\Backupdr\Resource;

use Google\Service\Backupdr\InitializeServiceRequest;
use Google\Service\Backupdr\Operation;


class ProjectsLocationsServiceConfig extends \Google\Service\Resource
{
  
  public function initialize($name, InitializeServiceRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('initialize', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsServiceConfig::class, 'Google_Service_Backupdr_Resource_ProjectsLocationsServiceConfig');
