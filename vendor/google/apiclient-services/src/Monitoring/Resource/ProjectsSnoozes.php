<?php


namespace Google\Service\Monitoring\Resource;

use Google\Service\Monitoring\ListSnoozesResponse;
use Google\Service\Monitoring\Snooze;


class ProjectsSnoozes extends \Google\Service\Resource
{
  
  public function create($parent, Snooze $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Snooze::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Snooze::class);
  }
  
  public function listProjectsSnoozes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSnoozesResponse::class);
  }
  
  public function patch($name, Snooze $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Snooze::class);
  }
}


class_alias(ProjectsSnoozes::class, 'Google_Service_Monitoring_Resource_ProjectsSnoozes');
