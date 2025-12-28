<?php


namespace Google\Service\Texttospeech\Resource;

use Google\Service\Texttospeech\ListOperationsResponse;
use Google\Service\Texttospeech\Operation;


class ProjectsLocationsOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listProjectsLocationsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOperationsResponse::class);
  }
}


class_alias(ProjectsLocationsOperations::class, 'Google_Service_Texttospeech_Resource_ProjectsLocationsOperations');
