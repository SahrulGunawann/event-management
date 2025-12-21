<?php


namespace Google\Service\VMMigrationService\Resource;

use Google\Service\VMMigrationService\ExtendMigrationRequest;
use Google\Service\VMMigrationService\FinalizeMigrationRequest;
use Google\Service\VMMigrationService\ListMigratingVmsResponse;
use Google\Service\VMMigrationService\MigratingVm;
use Google\Service\VMMigrationService\Operation;
use Google\Service\VMMigrationService\PauseMigrationRequest;
use Google\Service\VMMigrationService\ResumeMigrationRequest;
use Google\Service\VMMigrationService\StartMigrationRequest;


class ProjectsLocationsSourcesMigratingVms extends \Google\Service\Resource
{
  
  public function create($parent, MigratingVm $postBody, $optParams = [])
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
  
  public function extendMigration($migratingVm, ExtendMigrationRequest $postBody, $optParams = [])
  {
    $params = ['migratingVm' => $migratingVm, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('extendMigration', [$params], Operation::class);
  }
  
  public function finalizeMigration($migratingVm, FinalizeMigrationRequest $postBody, $optParams = [])
  {
    $params = ['migratingVm' => $migratingVm, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('finalizeMigration', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MigratingVm::class);
  }
  
  public function listProjectsLocationsSourcesMigratingVms($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMigratingVmsResponse::class);
  }
  
  public function patch($name, MigratingVm $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function pauseMigration($migratingVm, PauseMigrationRequest $postBody, $optParams = [])
  {
    $params = ['migratingVm' => $migratingVm, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('pauseMigration', [$params], Operation::class);
  }
  
  public function resumeMigration($migratingVm, ResumeMigrationRequest $postBody, $optParams = [])
  {
    $params = ['migratingVm' => $migratingVm, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resumeMigration', [$params], Operation::class);
  }
  
  public function startMigration($migratingVm, StartMigrationRequest $postBody, $optParams = [])
  {
    $params = ['migratingVm' => $migratingVm, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('startMigration', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsSourcesMigratingVms::class, 'Google_Service_VMMigrationService_Resource_ProjectsLocationsSourcesMigratingVms');
