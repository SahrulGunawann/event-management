<?php


namespace Google\Service\Logging\Resource;

use Google\Service\Logging\ListLogsResponse;


class ProjectsLocationsBucketsViewsLogs extends \Google\Service\Resource
{
  
  public function listProjectsLocationsBucketsViewsLogs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLogsResponse::class);
  }
}


class_alias(ProjectsLocationsBucketsViewsLogs::class, 'Google_Service_Logging_Resource_ProjectsLocationsBucketsViewsLogs');
