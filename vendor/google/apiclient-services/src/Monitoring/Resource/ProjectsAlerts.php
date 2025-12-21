<?php


namespace Google\Service\Monitoring\Resource;

use Google\Service\Monitoring\Alert;
use Google\Service\Monitoring\ListAlertsResponse;


class ProjectsAlerts extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Alert::class);
  }
  
  public function listProjectsAlerts($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAlertsResponse::class);
  }
}


class_alias(ProjectsAlerts::class, 'Google_Service_Monitoring_Resource_ProjectsAlerts');
