<?php


namespace Google\Service\Dns\Resource;

use Google\Service\Dns\Project;


class Projects extends \Google\Service\Resource
{
  
  public function get($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Project::class);
  }
}


class_alias(Projects::class, 'Google_Service_Dns_Resource_Projects');
