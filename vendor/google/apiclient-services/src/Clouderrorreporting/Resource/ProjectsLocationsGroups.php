<?php


namespace Google\Service\Clouderrorreporting\Resource;

use Google\Service\Clouderrorreporting\ErrorGroup;


class ProjectsLocationsGroups extends \Google\Service\Resource
{
  
  public function get($groupName, $optParams = [])
  {
    $params = ['groupName' => $groupName];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ErrorGroup::class);
  }
  
  public function update($name, ErrorGroup $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], ErrorGroup::class);
  }
}


class_alias(ProjectsLocationsGroups::class, 'Google_Service_Clouderrorreporting_Resource_ProjectsLocationsGroups');
