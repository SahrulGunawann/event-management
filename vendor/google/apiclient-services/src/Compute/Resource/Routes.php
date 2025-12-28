<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\Route;
use Google\Service\Compute\RouteList;


class Routes extends \Google\Service\Resource
{
  
  public function delete($project, $route, $optParams = [])
  {
    $params = ['project' => $project, 'route' => $route];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $route, $optParams = [])
  {
    $params = ['project' => $project, 'route' => $route];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Route::class);
  }
  
  public function insert($project, Route $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listRoutes($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], RouteList::class);
  }
}


class_alias(Routes::class, 'Google_Service_Compute_Resource_Routes');
