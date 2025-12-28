<?php


namespace Google\Service\VMMigrationService\Resource;

use Google\Service\VMMigrationService\ListUtilizationReportsResponse;
use Google\Service\VMMigrationService\Operation;
use Google\Service\VMMigrationService\UtilizationReport;


class ProjectsLocationsSourcesUtilizationReports extends \Google\Service\Resource
{
  
  public function create($parent, UtilizationReport $postBody, $optParams = [])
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
    return $this->call('get', [$params], UtilizationReport::class);
  }
  
  public function listProjectsLocationsSourcesUtilizationReports($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListUtilizationReportsResponse::class);
  }
}


class_alias(ProjectsLocationsSourcesUtilizationReports::class, 'Google_Service_VMMigrationService_Resource_ProjectsLocationsSourcesUtilizationReports');
