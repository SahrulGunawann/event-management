<?php


namespace Google\Service\DatabaseMigrationService\Resource;

use Google\Service\DatabaseMigrationService\DatamigrationEmpty;
use Google\Service\DatabaseMigrationService\ImportMappingRulesRequest;
use Google\Service\DatabaseMigrationService\ListMappingRulesResponse;
use Google\Service\DatabaseMigrationService\MappingRule;
use Google\Service\DatabaseMigrationService\Operation;


class ProjectsLocationsConversionWorkspacesMappingRules extends \Google\Service\Resource
{
  
  public function create($parent, MappingRule $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], MappingRule::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], DatamigrationEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MappingRule::class);
  }
  
  public function import($parent, ImportMappingRulesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('import', [$params], Operation::class);
  }
  
  public function listProjectsLocationsConversionWorkspacesMappingRules($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMappingRulesResponse::class);
  }
}


class_alias(ProjectsLocationsConversionWorkspacesMappingRules::class, 'Google_Service_DatabaseMigrationService_Resource_ProjectsLocationsConversionWorkspacesMappingRules');
