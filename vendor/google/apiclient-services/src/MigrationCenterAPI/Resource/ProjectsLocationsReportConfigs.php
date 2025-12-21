<?php


namespace Google\Service\MigrationCenterAPI\Resource;

use Google\Service\MigrationCenterAPI\ListReportConfigsResponse;
use Google\Service\MigrationCenterAPI\Operation;
use Google\Service\MigrationCenterAPI\ReportConfig;


class ProjectsLocationsReportConfigs extends \Google\Service\Resource
{
  
  public function create($parent, ReportConfig $postBody, $optParams = [])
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
    return $this->call('get', [$params], ReportConfig::class);
  }
  
  public function listProjectsLocationsReportConfigs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListReportConfigsResponse::class);
  }
}


class_alias(ProjectsLocationsReportConfigs::class, 'Google_Service_MigrationCenterAPI_Resource_ProjectsLocationsReportConfigs');
