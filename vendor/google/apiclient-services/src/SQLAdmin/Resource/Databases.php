<?php


namespace Google\Service\SQLAdmin\Resource;

use Google\Service\SQLAdmin\Database;
use Google\Service\SQLAdmin\DatabasesListResponse;
use Google\Service\SQLAdmin\Operation;


class Databases extends \Google\Service\Resource
{
  
  public function delete($project, $instance, $database, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'database' => $database];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $instance, $database, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'database' => $database];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Database::class);
  }
  
  public function insert($project, $instance, Database $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listDatabases($project, $instance, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], DatabasesListResponse::class);
  }
  
  public function patch($project, $instance, $database, Database $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'database' => $database, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function update($project, $instance, $database, Database $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'database' => $database, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}


class_alias(Databases::class, 'Google_Service_SQLAdmin_Resource_Databases');
