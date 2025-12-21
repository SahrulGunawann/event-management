<?php


namespace Google\Service\Config\Resource;

use Google\Service\Config\ExportRevisionStatefileRequest;
use Google\Service\Config\ListRevisionsResponse;
use Google\Service\Config\Revision;
use Google\Service\Config\Statefile;


class ProjectsLocationsDeploymentsRevisions extends \Google\Service\Resource
{
  
  public function exportState($parent, ExportRevisionStatefileRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('exportState', [$params], Statefile::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Revision::class);
  }
  
  public function listProjectsLocationsDeploymentsRevisions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRevisionsResponse::class);
  }
}


class_alias(ProjectsLocationsDeploymentsRevisions::class, 'Google_Service_Config_Resource_ProjectsLocationsDeploymentsRevisions');
