<?php


namespace Google\Service\GameServices\Resource;

use Google\Service\GameServices\GameServerConfig;
use Google\Service\GameServices\ListGameServerConfigsResponse;
use Google\Service\GameServices\Operation;


class ProjectsLocationsGameServerDeploymentsConfigs extends \Google\Service\Resource
{
  
  public function create($parent, GameServerConfig $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GameServerConfig::class);
  }
  
  public function listProjectsLocationsGameServerDeploymentsConfigs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGameServerConfigsResponse::class);
  }
}


class_alias(ProjectsLocationsGameServerDeploymentsConfigs::class, 'Google_Service_GameServices_Resource_ProjectsLocationsGameServerDeploymentsConfigs');
