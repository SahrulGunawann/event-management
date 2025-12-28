<?php


namespace Google\Service\Bigquery\Resource;

use Google\Service\Bigquery\GetServiceAccountResponse;
use Google\Service\Bigquery\ProjectList;


class Projects extends \Google\Service\Resource
{
  
  public function getServiceAccount($projectId, $optParams = [])
  {
    $params = ['projectId' => $projectId];
    $params = array_merge($params, $optParams);
    return $this->call('getServiceAccount', [$params], GetServiceAccountResponse::class);
  }
  
  public function listProjects($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ProjectList::class);
  }
}


class_alias(Projects::class, 'Google_Service_Bigquery_Resource_Projects');
