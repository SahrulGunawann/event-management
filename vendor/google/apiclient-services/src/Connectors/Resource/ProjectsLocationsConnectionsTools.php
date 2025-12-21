<?php


namespace Google\Service\Connectors\Resource;

use Google\Service\Connectors\ExecuteToolRequest;
use Google\Service\Connectors\ExecuteToolResponse;
use Google\Service\Connectors\ListToolsResponse;


class ProjectsLocationsConnectionsTools extends \Google\Service\Resource
{
  
  public function execute($name, ExecuteToolRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('execute', [$params], ExecuteToolResponse::class);
  }
  
  public function listProjectsLocationsConnectionsTools($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListToolsResponse::class);
  }
}


class_alias(ProjectsLocationsConnectionsTools::class, 'Google_Service_Connectors_Resource_ProjectsLocationsConnectionsTools');
