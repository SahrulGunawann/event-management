<?php


namespace Google\Service\Iam\Resource;

use Google\Service\Iam\Operation;


class ProjectsLocationsWorkloadIdentityPoolsProvidersKeysOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsWorkloadIdentityPoolsProvidersKeysOperations::class, 'Google_Service_Iam_Resource_ProjectsLocationsWorkloadIdentityPoolsProvidersKeysOperations');
