<?php


namespace Google\Service\WorkloadManager\Resource;

use Google\Service\WorkloadManager\WorkloadmanagerEmpty;


class ProjectsLocationsSapSystems extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], WorkloadmanagerEmpty::class);
  }
}


class_alias(ProjectsLocationsSapSystems::class, 'Google_Service_WorkloadManager_Resource_ProjectsLocationsSapSystems');
