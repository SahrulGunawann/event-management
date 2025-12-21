<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\AutonomousDatabase;
use Google\Service\OracleDatabase\FailoverAutonomousDatabaseRequest;
use Google\Service\OracleDatabase\GenerateAutonomousDatabaseWalletRequest;
use Google\Service\OracleDatabase\GenerateAutonomousDatabaseWalletResponse;
use Google\Service\OracleDatabase\ListAutonomousDatabasesResponse;
use Google\Service\OracleDatabase\Operation;
use Google\Service\OracleDatabase\RestartAutonomousDatabaseRequest;
use Google\Service\OracleDatabase\RestoreAutonomousDatabaseRequest;
use Google\Service\OracleDatabase\StartAutonomousDatabaseRequest;
use Google\Service\OracleDatabase\StopAutonomousDatabaseRequest;
use Google\Service\OracleDatabase\SwitchoverAutonomousDatabaseRequest;


class ProjectsLocationsAutonomousDatabases extends \Google\Service\Resource
{
  
  public function create($parent, AutonomousDatabase $postBody, $optParams = [])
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
  
  public function failover($name, FailoverAutonomousDatabaseRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('failover', [$params], Operation::class);
  }
  
  public function generateWallet($name, GenerateAutonomousDatabaseWalletRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generateWallet', [$params], GenerateAutonomousDatabaseWalletResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AutonomousDatabase::class);
  }
  
  public function listProjectsLocationsAutonomousDatabases($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAutonomousDatabasesResponse::class);
  }
  
  public function patch($name, AutonomousDatabase $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function restart($name, RestartAutonomousDatabaseRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('restart', [$params], Operation::class);
  }
  
  public function restore($name, RestoreAutonomousDatabaseRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('restore', [$params], Operation::class);
  }
  
  public function start($name, StartAutonomousDatabaseRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('start', [$params], Operation::class);
  }
  
  public function stop($name, StopAutonomousDatabaseRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('stop', [$params], Operation::class);
  }
  
  public function switchover($name, SwitchoverAutonomousDatabaseRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('switchover', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsAutonomousDatabases::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsAutonomousDatabases');
