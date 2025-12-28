<?php


namespace Google\Service\Storage\Resource;

use Google\Service\Storage\ServiceAccount;


class ProjectsServiceAccount extends \Google\Service\Resource
{
  
  public function get($projectId, $optParams = [])
  {
    $params = ['projectId' => $projectId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ServiceAccount::class);
  }
}


class_alias(ProjectsServiceAccount::class, 'Google_Service_Storage_Resource_ProjectsServiceAccount');
