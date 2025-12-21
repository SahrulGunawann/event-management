<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\ListUpgradesResponse;
use Google\Service\VMwareEngine\Operation;
use Google\Service\VMwareEngine\Upgrade;


class ProjectsLocationsPrivateCloudsUpgrades extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Upgrade::class);
  }
  
  public function listProjectsLocationsPrivateCloudsUpgrades($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListUpgradesResponse::class);
  }
  
  public function patch($name, Upgrade $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsPrivateCloudsUpgrades::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocationsPrivateCloudsUpgrades');
