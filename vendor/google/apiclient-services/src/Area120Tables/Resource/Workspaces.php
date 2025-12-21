<?php


namespace Google\Service\Area120Tables\Resource;

use Google\Service\Area120Tables\ListWorkspacesResponse;
use Google\Service\Area120Tables\Workspace;


class Workspaces extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Workspace::class);
  }
  
  public function listWorkspaces($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListWorkspacesResponse::class);
  }
}


class_alias(Workspaces::class, 'Google_Service_Area120Tables_Resource_Workspaces');
